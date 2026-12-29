<?php
/**
 * Shared page layout.
 *
 * Expected (optional) variables:
 * @var \AATech\I18n  $t
 * @var array         $config
 * @var string        $pageTitle
 * @var string        $content    Rendered page body (required).
 * @var string        $base       Relative base path ("." for public, ".." for admin).
 * @var string        $active     Active nav key.
 * @var string|null   $flash
 * @var string|null   $flashType
 */

use AATech\Icon;
use AATech\I18n;
use AATech\Security;

$base        = $base ?? '.';
$pageTitle   = $pageTitle ?? $t->get('app.name');
$active      = $active ?? '';
$flash       = $flash ?? null;
$flashType   = $flashType ?? 'info';
$e           = static fn (?string $v): string => Security::e($v);
$currentLang = $t->locale();
$navItems    = [
    'home'      => ['label' => 'nav.home', 'href' => $base . '/index.php'],
    'analyze'   => ['label' => 'nav.analyze', 'href' => $base . '/analyze.php'],
    'resources' => ['label' => 'nav.resources', 'href' => $base . '/resources.php'],
    'about'     => ['label' => 'nav.about', 'href' => $base . '/about.php'],
    'privacy'   => ['label' => 'nav.privacy', 'href' => $base . '/privacy.php'],
];
?>
<!DOCTYPE html>
<html lang="<?= $e($currentLang) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= $e($t->get('app.tagline')) ?>">
    <meta name="theme-color" content="#0b6e4f">
    <title><?= $e($pageTitle) ?> &middot; <?= $e($t->get('app.short')) ?></title>
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/css/style.css">
</head>
<body class="site">
<a class="skip-link" href="#main"><?= $e($t->get('common.skip_to_content')) ?></a>

<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= $e($base) ?>/index.php">
            <span class="brand-mark"><?= Icon::svg('shield', 26) ?></span>
            <span class="brand-text">
                <strong><?= $e($t->get('app.short')) ?></strong>
                <small>AATech Integrated Solutions Ltd</small>
            </span>
        </a>

        <input type="checkbox" id="nav-toggle" class="nav-toggle" hidden>
        <label for="nav-toggle" class="nav-toggle-label" aria-label="Menu">
            <span></span><span></span><span></span>
        </label>

        <nav class="site-nav" aria-label="Main">
            <?php foreach ($navItems as $key => $item): ?>
                <a href="<?= $e($item['href']) ?>" class="<?= $active === $key ? 'is-active' : '' ?>">
                    <?= $e($t->get($item['label'])) ?>
                </a>
            <?php endforeach; ?>
            <div class="lang-switch" role="group" aria-label="<?= $e($t->get('lang.switch')) ?>">
                <span class="lang-icon"><?= Icon::svg('globe', 18) ?></span>
                <?php foreach (I18n::SUPPORTED as $code): ?>
                    <a href="<?= $e($base) ?>/lang.php?lang=<?= $e($code) ?>"
                       class="<?= $currentLang === $code ? 'is-active' : '' ?>"
                       hreflang="<?= $e($code) ?>"><?= $e($t->get('lang.' . ($code === 'en' ? 'english' : 'hausa'))) ?></a>
                <?php endforeach; ?>
            </div>
        </nav>
    </div>
</header>

<main id="main" class="site-main">
    <?php if ($flash !== null): ?>
        <div class="container">
            <div class="alert alert-<?= $e($flashType) ?>" role="status"><?= $e($flash) ?></div>
        </div>
    <?php endif; ?>
    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-brand">
            <span class="brand-mark"><?= Icon::svg('shield', 22) ?></span>
            <div>
                <strong><?= $e($t->get('app.short')) ?></strong>
                <p><?= $e($t->get('footer.tagline')) ?></p>
            </div>
        </div>
        <div class="footer-links">
            <a href="<?= $e($base) ?>/about.php"><?= $e($t->get('nav.about')) ?></a>
            <a href="<?= $e($base) ?>/privacy.php"><?= $e($t->get('nav.privacy')) ?></a>
            <a href="<?= $e($base) ?>/resources.php"><?= $e($t->get('nav.resources')) ?></a>
            <a href="mailto:aatechsolutionltd@gmail.com"><?= $e($t->get('footer.contact')) ?></a>
            <a href="<?= $e($base) ?>/admin/login.php"><?= $e($t->get('nav.admin')) ?></a>
        </div>
        <p class="footer-meta">
            &copy; <?= date('Y') ?> AATech Integrated Solutions Ltd &middot;
            <?= $e($t->get('footer.license')) ?>
        </p>
        <p class="footer-disclaimer"><?= $e($t->get('footer.disclaimer')) ?></p>
    </div>
</footer>

<script src="<?= $e($base) ?>/assets/js/app.js" defer></script>
</body>
</html>
