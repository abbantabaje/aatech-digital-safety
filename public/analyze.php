<?php
/**
 * Public message checker: shows the form (GET) and processes submissions (POST).
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

$ctx    = require __DIR__ . '/../src/web_init.php';
$t      = $ctx['t'];
$config = $ctx['config'];
$db     = $ctx['db'];

$provider   = $ctx['provider'];
$analyzer   = $ctx['analyzer'];
$rateLimiter = $ctx['rateLimiter'];

$maxLength  = (int) $config['security']['max_message_length'];
$settings   = new \AATech\Repository\SettingRepository($db);
$analyzerEnabled = $settings->bool('public_analyzer_enabled', true);

$error = null;
$old   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    \AATech\Csrf::assertValid($_POST['_token'] ?? null);

    $message = trim((string) ($_POST['message'] ?? ''));
    $old     = $message;

    $ipHash = \AATech\Security::hashIp(\AATech\Security::clientIp($_SERVER), $config['security']['ip_salt']);

    if (!$analyzerEnabled) {
        $error = $t->get('analyze.err.disabled');
    } elseif ($message === '') {
        $error = $t->get('analyze.err.empty');
    } elseif (mb_strlen($message) > $maxLength) {
        $error = $t->get('analyze.err.too_long', ['max' => $maxLength]);
    } else {
        // Rate limiting (per pseudonymised IP).
        $limit = $rateLimiter->hit(
            'analyze',
            $ipHash,
            (int) $config['security']['rate_limit_max'],
            (int) $config['security']['rate_limit_window']
        );

        if (!$limit['allowed']) {
            $minutes = max(1, (int) ceil($limit['retry_after'] / 60));
            $error   = $t->get('analyze.err.rate', ['max' => $limit['max'], 'minutes' => $minutes]);
        } else {
            $result = $analyzer->analyze($message, $t->locale(), $t);

            $reference = \AATech\Security::publicReference();
            $repo = new \AATech\Repository\AnalysisRepository($db, true);
            for ($i = 0; $i < 5 && $repo->findByReference($reference) !== null; $i++) {
                $reference = \AATech\Security::publicReference();
            }

            $repo->save($message, $result, [
                'reference' => $reference,
                'lang'      => $t->locale(),
                'ip_hash'   => $ipHash,
                'store_raw' => !empty($_POST['store_raw']),
            ]);

            \AATech\View::render('result', [
                't'            => $t,
                'config'       => $config,
                'result'       => $result,
                'reference'    => $reference,
                'aiConfigured' => $provider->isConfigured(),
                'pageTitle'    => $t->get('result.title'),
                'active'       => 'analyze',
            ]);
            exit;
        }
    }
}

\AATech\View::render('analyze', [
    't'            => $t,
    'config'       => $config,
    'csrfField'    => \AATech\Csrf::field(),
    'maxLength'    => $maxLength,
    'error'        => $error,
    'old'          => $old,
    'aiConfigured' => $provider->isConfigured(),
    'pageTitle'    => $t->get('analyze.title'),
    'active'       => 'analyze',
]);
