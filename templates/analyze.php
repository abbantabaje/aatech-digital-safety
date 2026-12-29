<?php
/**
 * Analyze form.
 *
 * @var \AATech\I18n $t
 * @var string $csrfField
 * @var int $maxLength
 * @var string|null $error
 * @var string $old
 * @var bool $aiConfigured
 */

use AATech\Icon;
use AATech\Security;

$base = '.';
$e    = static fn (?string $v): string => Security::e($v);
?>
<section class="container">
    <div class="grid grid-2">
        <div>
            <h1><?= Icon::svg('search', 28) ?> <?= $e($t->get('analyze.title')) ?></h1>
            <p class="muted"><?= $e($t->get('analyze.intro')) ?></p>

            <?php if ($error !== null): ?>
                <div class="alert alert-error" role="alert"><?= $e($error) ?></div>
            <?php endif; ?>

            <?php if (!$aiConfigured): ?>
                <div class="alert alert-warning">
                    <?= $e($t->get('result.ai.unavailable_note')) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="analyze.php" data-analyze-form
                  data-busy="<?= $e($t->get('analyze.analyzing')) ?>">
                <?= $csrfField ?>
                <div class="form-row">
                    <label class="form-label" for="message"><?= $e($t->get('analyze.label')) ?></label>
                    <textarea id="message" name="message" required maxlength="<?= (int) $maxLength ?>"
                              placeholder="<?= $e($t->get('analyze.placeholder')) ?>"><?= $e($old) ?></textarea>
                    <div class="form-actions mt-1">
                        <span class="form-hint" data-counter data-max="<?= (int) $maxLength ?>">0 / <?= (int) $maxLength ?></span>
                    </div>
                </div>

                <div class="checkbox-row">
                    <input type="checkbox" id="store_raw" name="store_raw" value="1">
                    <label for="store_raw">
                        <?= $e($t->get('analyze.retention')) ?>
                        <span class="form-hint"><?= $e($t->get('analyze.retention.hint')) ?></span>
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" data-busy="<?= $e($t->get('analyze.analyzing')) ?>">
                        <?= Icon::svg('send', 18) ?> <span data-label><?= $e($t->get('analyze.submit')) ?></span>
                    </button>
                </div>
            </form>
        </div>

        <aside>
            <div class="card">
                <h3><?= Icon::svg('lock', 20) ?> <?= $e($t->get('nav.privacy')) ?></h3>
                <p class="muted mb-0"><?= $e($t->get('analyze.privacy.note')) ?></p>
            </div>
            <div class="card mt-2">
                <h3><?= Icon::svg('info', 20) ?> <?= $e($t->get('home.how.title')) ?></h3>
                <ol class="muted stack-sm" style="padding-left:18px;margin:0">
                    <li><?= $e($t->get('home.how.step1.desc')) ?></li>
                    <li><?= $e($t->get('home.how.step2.desc')) ?></li>
                    <li><?= $e($t->get('home.how.step3.desc')) ?></li>
                </ol>
            </div>
            <div class="card mt-2">
                <a class="btn btn-secondary btn-block" href="resources.php">
                    <?= Icon::svg('book', 18) ?> <?= $e($t->get('home.hero.secondary')) ?>
                </a>
            </div>
        </aside>
    </div>
</section>
