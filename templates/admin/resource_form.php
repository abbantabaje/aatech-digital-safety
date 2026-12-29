<?php
/**
 * Admin: create/edit a resource.
 *
 * @var \AATech\I18n $t
 * @var array $item
 * @var bool $isNew
 * @var string $csrfField
 */

use AATech\Icon;
use AATech\Security;

$e = static fn (?string $v): string => Security::e($v);
?>
<div class="admin-head">
    <div>
        <h1><?= Icon::svg('edit', 26) ?> <?= $e($isNew ? $t->get('admin.resources.new') : $t->get('admin.resources.edit')) ?></h1>
    </div>
    <a class="btn btn-secondary btn-sm" href="resources.php"><?= $e($t->get('common.back')) ?></a>
</div>

<form method="post" action="resource_edit.php" class="card">
    <?= $csrfField ?>
    <?php if (!$isNew): ?>
        <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
    <?php endif; ?>

    <div class="grid grid-2">
        <div class="form-row">
            <label class="form-label" for="slug"><?= $e($t->get('admin.form.slug')) ?></label>
            <input type="text" id="slug" name="slug" required value="<?= $e((string) $item['slug']) ?>">
        </div>
        <div class="form-row">
            <label class="form-label" for="category"><?= $e($t->get('admin.form.category')) ?></label>
            <input type="text" id="category" name="category" value="<?= $e((string) $item['category']) ?>"
                   placeholder="misinformation|scams|accounts|privacy|wellbeing|general">
        </div>
    </div>

    <div class="grid grid-3">
        <div class="form-row">
            <label class="form-label" for="icon"><?= $e($t->get('admin.form.icon')) ?></label>
            <input type="text" id="icon" name="icon" value="<?= $e((string) $item['icon']) ?>" placeholder="book">
        </div>
        <div class="form-row">
            <label class="form-label" for="reading_minutes"><?= $e($t->get('admin.form.minutes')) ?></label>
            <input type="text" id="reading_minutes" name="reading_minutes" value="<?= (int) $item['reading_minutes'] ?>">
        </div>
        <div class="form-row">
            <label class="form-label" for="sort_order"><?= $e($t->get('admin.form.order')) ?></label>
            <input type="text" id="sort_order" name="sort_order" value="<?= (int) $item['sort_order'] ?>">
        </div>
    </div>

    <div class="grid grid-2">
        <div class="form-row">
            <label class="form-label" for="title_en"><?= $e($t->get('admin.form.title_en')) ?></label>
            <input type="text" id="title_en" name="title_en" required value="<?= $e((string) $item['title_en']) ?>">
        </div>
        <div class="form-row">
            <label class="form-label" for="title_ha"><?= $e($t->get('admin.form.title_ha')) ?></label>
            <input type="text" id="title_ha" name="title_ha" required value="<?= $e((string) $item['title_ha']) ?>">
        </div>
    </div>

    <div class="grid grid-2">
        <div class="form-row">
            <label class="form-label" for="summary_en"><?= $e($t->get('admin.form.summary_en')) ?></label>
            <textarea id="summary_en" name="summary_en" style="min-height:90px" required><?= $e((string) $item['summary_en']) ?></textarea>
        </div>
        <div class="form-row">
            <label class="form-label" for="summary_ha"><?= $e($t->get('admin.form.summary_ha')) ?></label>
            <textarea id="summary_ha" name="summary_ha" style="min-height:90px" required><?= $e((string) $item['summary_ha']) ?></textarea>
        </div>
    </div>

    <div class="grid grid-2">
        <div class="form-row">
            <label class="form-label" for="body_en"><?= $e($t->get('admin.form.body_en')) ?></label>
            <textarea id="body_en" name="body_en" style="min-height:200px" required><?= $e((string) $item['body_en']) ?></textarea>
        </div>
        <div class="form-row">
            <label class="form-label" for="body_ha"><?= $e($t->get('admin.form.body_ha')) ?></label>
            <textarea id="body_ha" name="body_ha" style="min-height:200px" required><?= $e((string) $item['body_ha']) ?></textarea>
        </div>
    </div>

    <div class="checkbox-row">
        <input type="checkbox" id="is_published" name="is_published" value="1" <?= $item['is_published'] ? 'checked' : '' ?>>
        <label for="is_published"><?= $e($t->get('admin.form.published')) ?></label>
    </div>

    <button type="submit" class="btn btn-primary"><?= Icon::svg('check', 18) ?> <?= $e($t->get('admin.form.save')) ?></button>
</form>
