<?php
/**
 * Admin layout (separate chrome from the public site).
 *
 * @var \AATech\I18n $t
 * @var string $content
 * @var array $adminUser
 * @var string $active
 * @var string $pageTitle
 * @var string|null $flash
 * @var string|null $flashType
 */

use AATech\Icon;
use AATech\Security;

$base      = '..';
$active    = $active ?? '';
$pageTitle = $pageTitle ?? $t->get('admin.dashboard.title');
$flash     = $flash ?? null;
$flashType = $flashType ?? 'info';
$e         = static fn (?string $v): string => Security::e($v);
$nav = [
    'dashboard'   => ['label' => 'admin.nav.dashboard', 'href' => 'index.php', 'icon' => 'dashboard'],
    'submissions' => ['label' => 'admin.nav.submissions', 'href' => 'submissions.php', 'icon' => 'list'],
    'resources'   => ['label' => 'admin.nav.resources', 'href' => 'resources.php', 'icon' => 'book'],
    'audit'       => ['label' => 'admin.nav.audit', 'href' => 'audit.php', 'icon' => 'clock'],
];
?>
<!DOCTYPE html>
<html lang="<?= $e($t->locale()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= $e($pageTitle) ?> &middot; Admin</title>
    <link rel="stylesheet" href="<?= $e($base) ?>/assets/css/style.css">
</head>
<body class="admin-body">
<div class="admin-shell">
    <aside class="admin-side">
        <a class="brand" href="<?= $e($base) ?>/index.php">
            <span class="brand-mark"><?= Icon::svg('shield', 22) ?></span>
            <span class="brand-text"><strong><?= $e($t->get('app.short')) ?></strong></span>
        </a>
        <?php foreach ($nav as $key => $item): ?>
            <a href="<?= $e($item['href']) ?>" class="<?= $active === $key ? 'is-active' : '' ?>">
                <?= Icon::svg($item['icon'], 18) ?> <?= $e($t->get($item['label'])) ?>
            </a>
        <?php endforeach; ?>
        <span class="spacer"></span>
        <a href="<?= $e($base) ?>/index.php" target="_blank" rel="noopener">
            <?= Icon::svg('globe', 18) ?> <?= $e($t->get('admin.nav.view_site')) ?>
        </a>
        <a href="logout.php"><?= Icon::svg('logout', 18) ?> <?= $e($t->get('admin.signout')) ?></a>
    </aside>

    <main class="admin-main">
        <?php if ($flash !== null): ?>
            <div class="alert alert-<?= $e($flashType) ?>"><?= $e($flash) ?></div>
        <?php endif; ?>
        <?= $content ?>
    </main>
</div>
<script src="<?= $e($base) ?>/assets/js/app.js" defer></script>
</body>
</html>
