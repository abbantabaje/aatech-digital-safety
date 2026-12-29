<?php
/**
 * Admin: analyses list.
 *
 * @var \AATech\I18n $t
 * @var array $rows
 * @var string|null $filter
 */

use AATech\Icon;
use AATech\Security;

$e = static fn (?string $v): string => Security::e($v);
?>
<div class="admin-head">
    <div>
        <h1><?= Icon::svg('list', 26) ?> <?= $e($t->get('admin.submissions.title')) ?></h1>
        <p><?= $e($t->get('admin.submissions.subtitle')) ?></p>
    </div>
    <form method="get" action="submissions.php">
        <select name="risk" onchange="this.form.submit()">
            <option value=""><?= $e($t->get('admin.filter.all')) ?></option>
            <?php foreach (['high', 'medium', 'low'] as $opt): ?>
                <option value="<?= $e($opt) ?>" <?= $filter === $opt ? 'selected' : '' ?>><?= $e($t->get('result.risk.' . $opt)) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<table class="data">
    <thead>
        <tr>
            <th><?= $e($t->get('admin.table.reference')) ?></th>
            <th><?= $e($t->get('admin.table.date')) ?></th>
            <th><?= $e($t->get('admin.table.lang')) ?></th>
            <th><?= $e($t->get('admin.table.risk')) ?></th>
            <th><?= $e($t->get('admin.table.score')) ?></th>
            <th><?= $e($t->get('admin.table.category')) ?></th>
            <th><?= $e($t->get('admin.table.ai')) ?></th>
            <th><?= $e($t->get('admin.table.actions')) ?></th>
        </tr>
    </thead>
    <tbody>
    <?php if (empty($rows)): ?>
        <tr><td colspan="8" class="muted"><?= $e($t->get('admin.table.empty')) ?></td></tr>
    <?php else: ?>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= $e($row['reference']) ?></td>
                <td><?= $e((string) $row['created_at']) ?></td>
                <td><?= $e(strtoupper((string) $row['lang'])) ?></td>
                <td><span class="tag tag-<?= $e($row['risk_level']) ?>"><?= $e($t->get('result.risk.' . $row['risk_level'])) ?></span></td>
                <td><?= (int) $row['risk_score'] ?></td>
                <td><?= $e((string) $row['category']) ?></td>
                <td><?= $row['ai_used'] ? '<span class="tag tag-on">AI</span>' : '<span class="tag tag-off">-</span>' ?></td>
                <td><a class="btn btn-secondary btn-sm" href="submission.php?id=<?= (int) $row['id'] ?>"><?= $e($t->get('admin.table.view')) ?></a></td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>
    </tbody>
</table>
