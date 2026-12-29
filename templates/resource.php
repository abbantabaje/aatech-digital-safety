<?php
/**
 * Single resource.
 *
 * @var \AATech\I18n $t
 * @var array<string,mixed> $resource
 * @var string $title
 * @var string $body
 */

use AATech\Icon;
use AATech\Security;

$e = static fn (?string $v): string => Security::e($v);
$paragraphs = preg_split('/\n\s*\n/', trim($body)) ?: [];
?>
<section class="container">
    <p class="small muted"><a href="resources.php">&larr; <?= $e($t->get('resources.back')) ?></a></p>
    <article class="prose">
        <span class="cat" style="color:var(--green-700);font-weight:800;text-transform:uppercase;font-size:.75rem;letter-spacing:.04em">
            <?= $e($t->get('resources.category.' . $resource['category'])) ?>
        </span>
        <h1><?= Icon::svg($resource['icon'], 28) ?> <?= $e($title) ?></h1>
        <p class="small muted">
            <?= Icon::svg('clock', 16) ?>
            <?= $e($t->get('resources.minutes', ['minutes' => (int) $resource['reading_minutes']])) ?>
        </p>
        <?php foreach ($paragraphs as $paragraph): ?>
            <?php if (trim($paragraph) === '') { continue; } ?>
            <p><?= nl2br($e($paragraph)) ?></p>
        <?php endforeach; ?>
    </article>

    <div class="hero-actions mt-3">
        <a class="btn btn-secondary" href="resources.php"><?= Icon::svg('arrow', 18) ?> <?= $e($t->get('resources.back')) ?></a>
        <a class="btn btn-primary" href="analyze.php"><?= Icon::svg('search', 18) ?> <?= $e($t->get('nav.analyze')) ?></a>
    </div>
</section>
