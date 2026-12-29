<?php
/**
 * Admin login (standalone page).
 *
 * @var \AATech\I18n $t
 * @var string $csrfField
 * @var string|null $error
 */

use AATech\Icon;
use AATech\Security;

$e = static fn (?string $v): string => Security::e($v);
?>
<!DOCTYPE html>
<html lang="<?= $e($t->locale()) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= $e($t->get('admin.login.title')) ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="login-wrap">
    <div class="card login-card">
        <div style="text-align:center;margin-bottom:18px">
            <span class="brand-mark" style="width:56px;height:56px"><?= Icon::svg('shield', 30) ?></span>
            <h1 style="margin-top:12px;font-size:1.4rem"><?= $e($t->get('admin.login.title')) ?></h1>
            <p class="muted small mb-0"><?= $e($t->get('app.short')) ?></p>
        </div>

        <?php if ($error !== null): ?>
            <div class="alert alert-error" role="alert"><?= $e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <?= $csrfField ?>
            <div class="form-row">
                <label class="form-label" for="username"><?= $e($t->get('admin.username')) ?></label>
                <input type="text" id="username" name="username" required autofocus autocomplete="username">
            </div>
            <div class="form-row">
                <label class="form-label" for="password"><?= $e($t->get('admin.password')) ?></label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-primary btn-block"><?= Icon::svg('logout', 18) ?> <?= $e($t->get('admin.login.submit')) ?></button>
        </form>

        <p class="small muted mt-2 mb-0" style="text-align:center">
            <a href="../index.php"><?= $e($t->get('error.go_home')) ?></a>
        </p>
    </div>
</div>
</body>
</html>
