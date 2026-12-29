<?php
/**
 * Error page.
 *
 * @var \AATech\I18n $t
 * @var string $code
 * @var string $message
 */

use AATech\Icon;
use AATech\Security;

$e = static fn (?string $v): string => Security::e($v);
?>
<section class="container">
    <div class="card" style="text-align:center;max-width:560px;margin:40px auto">
        <h1><?= Icon::svg('alert', 30) ?> <?= (int) $code ?></h1>
        <p class="muted"><?= $e($message) ?></p>
        <a class="btn btn-primary" href="index.php"><?= $e($t->get('error.go_home')) ?></a>
    </div>
</section>
