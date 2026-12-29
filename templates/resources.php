<?php
/**
 * Resources list.
 *
 * @var \AATech\I18n $t
 * @var array<int,array<string,mixed>> $lessons
 */

use AATech\Icon;
use AATech\Security;

$e = static fn (?string $v): string => Security::e($v);
?>
<section class="container">
    <h1><?= Icon::svg('book', 28) ?> <?= $e($t->get('resources.title')) ?></h1>
    <p class="muted"><?= $e($t->get('resources.intro')) ?></p>

    <?php if (empty($lessons)): ?>
        <div class="card"><p class="muted mb-0"><?= $e($t->get('resources.empty')) ?></p></div>
    <?php else: ?>
        <div class="grid grid-3 mt-2">
            <?php foreach ($lessons as $lesson): ?>
                <article class="card resource-card">
                    <span class="cat"><?= $e($t->get('resources.category.' . $lesson['category'])) ?></span>
                    <h3><?= Icon::svg($lesson['icon'], 20) ?> <?= $e($t->locale() === 'ha' ? $lesson['title_ha'] : $lesson['title_en']) ?></h3>
                    <p class="muted"><?= $e($t->locale() === 'ha' ? $lesson['summary_ha'] : $lesson['summary_en']) ?></p>
                    <div class="resource-meta">
                        <?= Icon::svg('clock', 16) ?>
                        <?= $e($t->get('resources.minutes', ['minutes' => (int) $lesson['reading_minutes']])) ?>
                    </div>
                    <a class="btn btn-secondary btn-sm mt-1" href="resource.php?slug=<?= $e($lesson['slug']) ?>">
                        <?= $e($t->get('resources.read_more')) ?> <?= Icon::svg('arrow', 16) ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
