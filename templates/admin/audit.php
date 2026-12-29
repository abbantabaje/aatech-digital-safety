<?php
/**
 * Admin: activity log.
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
        <h1><?= Icon::svg('clock', 26) ?> <?= $e($t->get('admin.audit.title')) ?></h1>
        <p><?= $e($t->get('admin.audit.subtitle')) ?></p>
    </div>
</div>

<table class="data">
    <thead>
        <tr>
            <th><?= $e($t->get('admin.audit.when')) ?></th>
            <th><?= $e($t->get('admin.audit.user')) ?></th>
            <th><?= $e($t->get('admin.audit.action')) ?></th>
            <th>Entity</th>
            <th>Detail</th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($rows)): ?>
        <tr><td colspan="5" class="muted"><?= $e($t->get('admin.table.empty')) ?></td></tr>
    <?php else: ?>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= $e((string) $row['created_at']) ?></td>
                <td><?= $e((string) ($row['username'] ?? '—')) ?></td>
                <td><span class="tag tag-off"><?= $e((string) $row['action']) ?></span></td>
                <td><?= $e((string) ($row['entity'] ?? '') ?: '—') ?><?= $row['entity_id'] !== null ? ' #' . $e((string) $row['entity_id']) : '' ?></td>
                <td><?= $e((string) ($row['detail'] ?? '')) ?></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
