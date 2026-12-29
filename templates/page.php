<?php
/**
 * Static content page (About / Privacy).
 *
 * @var \AATech\I18n $t
 * @var string $title
 * @var string $body
 * @var string $contactEmail
 */

use AATech\Icon;
use AATech\Security;

$e = static fn (?string $v): string => Security::e($v);
$paragraphs = preg_split('/\n\s*\n/', trim($body)) ?: [];
?>
<section class="container">
    <article class="prose">
        <h1><?= Icon::svg('info', 28) ?> <?= $e($title) ?></h1>
        <?php foreach ($paragraphs as $paragraph): ?>
            <?php if (trim($paragraph) === '') { continue; } ?>
            <p><?= nl2br($e($paragraph)) ?></p>
        <?php endforeach; ?>
        <p>
            <strong><?= $e($t->get('about.contact')) ?>:</strong>
            <a href="mailto:<?= $e($contactEmail) ?>"><?= $e($contactEmail) ?></a>
        </p>
    </article>
</section>
