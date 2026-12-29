<?php
/**
 * JSON analysis API (programmatic access).
 *
 * POST JSON body: { "message": "...", "lang": "en|ha", "store_raw": false }
 * Response: JSON analysis result.
 *
 * Rate-limited per pseudonymised IP. No authentication (public tool), but it
 * never returns anything that could identify a user.
 *
 * @package AATech
 * @license MIT
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

try {
    $ctx = require __DIR__ . '/../../src/web_init.php';
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Service temporarily unavailable.']);
    exit;
}

$config = $ctx['config'];
$db     = $ctx['db'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed. Use POST.']);
    exit;
}

$rawBody = file_get_contents('php://input') ?: '';
$payload = json_decode($rawBody, true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$message = trim((string) ($payload['message'] ?? ''));
$lang    = \AATech\I18n::normalise((string) ($payload['lang'] ?? 'en'));
$maxLen  = (int) $config['security']['max_message_length'];

if ($message === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Field "message" is required.']);
    exit;
}
if (mb_strlen($message) > $maxLen) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => 'Message exceeds maximum length of ' . $maxLen . ' characters.']);
    exit;
}

$t       = \AATech\I18n::boot($lang);
$ipHash  = \AATech\Security::hashIp(\AATech\Security::clientIp($_SERVER), $config['security']['ip_salt']);

$limit = $ctx['rateLimiter']->hit('api', $ipHash, (int) $config['security']['rate_limit_max'], (int) $config['security']['rate_limit_window']);
if (!$limit['allowed']) {
    http_response_code(429);
    header('Retry-After: ' . $limit['retry_after']);
    echo json_encode(['ok' => false, 'error' => 'Rate limit exceeded. Try again in ' . $limit['retry_after'] . ' seconds.']);
    exit;
}

$result    = $ctx['analyzer']->analyze($message, $lang, $t);
$reference = \AATech\Security::publicReference();

$repo = new \AATech\Repository\AnalysisRepository($db, true);
$repo->save($message, $result, [
    'reference' => $reference,
    'lang'      => $lang,
    'ip_hash'   => $ipHash,
    'store_raw' => (bool) ($payload['store_raw'] ?? false),
]);

echo json_encode([
    'ok'              => true,
    'reference'       => $reference,
    'risk_level'      => $result->riskLevel,
    'risk_score'      => $result->riskScore,
    'category'        => $result->category,
    'is_scam'         => $result->isScam,
    'summary'         => $result->summary,
    'advice'          => $result->advice,
    'ai'              => [
        'available'  => $result->aiAvailable,
        'provider'   => $result->aiProvider,
        'model'      => $result->aiModel,
        'latency_ms' => $result->aiLatencyMs,
        'score'      => $result->aiScore,
        'error'      => $result->aiError,
    ],
    'heuristic_score' => $result->heuristicScore,
    'signals'         => $result->signals,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
