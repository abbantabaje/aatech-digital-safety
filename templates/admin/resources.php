<?php
/**
 * Admin: resources list.
 *
 * @var \AATech\I18n $t
 * @var array $rows
 */

use AATech\Icon;
use AATech\Security;

$e = static fn (?string $v): string => Security::e($v);
?>
<div class="admin-head">
    <div>
        <h1><?= Icon::svg('book', 26) ?> <?= $e($t->get('admin.resources.title')) ?></h1>
        <p><?= $e($t->get('admin.resources.subtitle')) ?></p>
    </div>
    <a class="btn btn-primary btn-sm" href="resource_edit.php"><?= Icon::svg('plus', 16) ?> <?= $e($t->get('admin.resources.new')) ?></a>
</div>

<table class="data">
    <thead>
        <tr>
            <th><?= $e($t->get('admin.table.category')) ?></th>
            <th><?= $e($t->get('admin.form.title_en')) ?></th>
            <th><?= $e($t->get('admin.form.order')) ?></th>
            <th><?= $e($t->get('admin.form.published')) ?></th>
            <th><?= $e($t->get('admin.table.actions')) ?></th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($rows)): ?>
        <tr><td colspan="5" class="muted"><?= $e($t->get('resources.empty')) ?></td></tr>
    <?php else: ?>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= $e($t->get('resources.category.' . $row['category'])) ?></td>
                <td><strong><?= $e((string) $row['title_en']) ?></strong><br><small class="muted"><?= $e((string) $row['slug']) ?></small></td>
                <td><?= (int) $row['sort_order'] ?></td>
                <td>
                    <span class="tag <?= $row['is_published'] ? 'tag-on' : 'tag-off' ?>">
                        <?= $e($row['is_published'] ? $t->get('common.yes') : $t->get('common.no')) ?>
                    </span>
                </td>
                <td style="white-space:nowrap">
                    <a class="btn btn-secondary btn-sm" href="resource_edit.php?id=<?= (int) $row['id'] ?>"><?= $e($t->get('admin.resources.edit')) ?></a>
                    <form method="post" action="resources.php" style="display:inline"
                          data-confirm="<?= $e($t->get('admin.resources.confirm_delete')) ?>">
                        <?= \AATech\Csrf::field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                        <button type="submit" class="btn btn-danger btn-sm"><?= Icon::svg('trash', 14) ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
