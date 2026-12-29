<?php
/**
 * Home page.
 *
 * @var \AATech\I18n $t
 * @var array $config
 * @var array $lessons
 * @var bool $aiConfigured
 */

use AATech\Icon;
use AATech\Security;

$base = '.';
$e    = static fn (?string $v): string => Security::e($v);
?>
<section class="container">
    <div class="hero">
        <h1><?= $e($t->get('home.hero.title')) ?></h1>
        <p class="lead"><?= $e($t->get('home.hero.subtitle')) ?></p>
        <div class="hero-actions">
            <a class="btn btn-primary" href="analyze.php">
                <?= Icon::svg('search', 20) ?> <?= $e($t->get('home.hero.cta')) ?>
            </a>
            <a class="btn btn-secondary" href="resources.php">
                <?= Icon::svg('book', 20) ?> <?= $e($t->get('home.hero.secondary')) ?>
            </a>
        </div>
    </div>

    <h2 class="section-title"><?= Icon::svg('check', 24) ?> <?= $e($t->get('home.features.title')) ?></h2>
    <div class="grid grid-4">
        <article class="card">
            <h3><span class="feature-icon"><?= Icon::svg('search', 20) ?></span> <?= $e($t->get('home.feature.analyze.title')) ?></h3>
            <p class="muted"><?= $e($t->get('home.feature.analyze.desc')) ?></p>
        </article>
        <article class="card">
            <h3><span class="feature-icon"><?= Icon::svg('globe', 20) ?></span> <?= $e($t->get('home.feature.bilingual.title')) ?></h3>
            <p class="muted"><?= $e($t->get('home.feature.bilingual.desc')) ?></p>
        </article>
        <article class="card">
            <h3><span class="feature-icon"><?= Icon::svg('book', 20) ?></span> <?= $e($t->get('home.feature.education.title')) ?></h3>
            <p class="muted"><?= $e($t->get('home.feature.education.desc')) ?></p>
        </article>
        <article class="card">
            <h3><span class="feature-icon"><?= Icon::svg('lock', 20) ?></span> <?= $e($t->get('home.feature.privacy.title')) ?></h3>
            <p class="muted"><?= $e($t->get('home.feature.privacy.desc')) ?></p>
        </article>
    </div>

    <h2 class="section-title mt-3"><?= Icon::svg('info', 24) ?> <?= $e($t->get('home.how.title')) ?></h2>
    <div class="grid grid-3">
        <article class="card">
            <h3><?= $e($t->get('home.how.step1.title')) ?></h3>
            <p class="muted"><?= $e($t->get('home.how.step1.desc')) ?></p>
        </article>
        <article class="card">
            <h3><?= $e($t->get('home.how.step2.title')) ?></h3>
            <p class="muted"><?= $e($t->get('home.how.step2.desc')) ?></p>
        </article>
        <article class="card">
            <h3><?= $e($t->get('home.how.step3.title')) ?></h3>
            <p class="muted"><?= $e($t->get('home.how.step3.desc')) ?></p>
        </article>
    </div>

    <?php if (!empty($lessons)): ?>
        <h2 class="section-title mt-3"><?= Icon::svg('book', 24) ?> <?= $e($t->get('home.education.title')) ?></h2>
        <div class="grid grid-3">
            <?php foreach (array_slice($lessons, 0, 3) as $lesson): ?>
                <article class="card resource-card">
                    <span class="cat"><?= $e($t->get('resources.category.' . $lesson['category'])) ?></span>
                    <h3><?= $e($t->locale() === 'ha' ? $lesson['title_ha'] : $lesson['title_en']) ?></h3>
                    <p class="muted"><?= $e($t->locale() === 'ha' ? $lesson['summary_ha'] : $lesson['summary_en']) ?></p>
                    <a class="btn btn-secondary btn-sm" href="resource.php?slug=<?= $e($lesson['slug']) ?>">
                        <?= $e($t->get('resources.read_more')) ?> <?= Icon::svg('arrow', 16) ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card mt-3">
        <h3><?= Icon::svg('info', 20) ?> <?= $e($t->get('home.trust.title')) ?></h3>
        <p class="muted mb-0"><?= $e($t->get('home.trust.body')) ?></p>
    </div>
</section>
