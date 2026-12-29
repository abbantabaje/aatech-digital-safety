<?php
/**
 * Admin dashboard.
 *
 * @var \AATech\I18n $t
 * @var array $stats
 * @var array $recent
 * @var array $topSignals
 * @var array $volume
 * @var bool $aiConfigured
 * @var string $aiProvider
 * @var string $aiModel
 * @var int $resourceCount
 */

use AATech\Icon;
use AATech\Security;

$e = static fn (?string $v): string => Security::e($v);
$maxVolume = 0;
foreach ($volume as $day) {
    $maxVolume = max($maxVolume, (int) $day['total']);
}
?>
<div class="admin-head">
    <div>
        <h1><?= Icon::svg('dashboard', 26) ?> <?= $e($t->get('admin.dashboard.title')) ?></h1>
        <p><?= $e($t->get('admin.dashboard.subtitle')) ?></p>
    </div>
</div>

<div class="grid grid-4">
    <div class="metric">
        <div class="label"><?= $e($t->get('admin.metric.total')) ?></div>
        <div class="value"><?= (int) $stats['total'] ?></div>
        <div class="sub"><?= $e($t->get('admin.metric.last7')) ?>: <?= (int) $stats['last7'] ?></div>
    </div>
    <div class="metric tone-high">
        <div class="label"><?= $e($t->get('admin.metric.high')) ?></div>
        <div class="value"><?= (int) $stats['high'] ?></div>
        <div class="sub"><?= $e($t->get('admin.metric.scams')) ?>: <?= (int) $stats['scams'] ?></div>
    </div>
    <div class="metric tone-medium">
        <div class="label"><?= $e($t->get('admin.metric.medium')) ?></div>
        <div class="value"><?= (int) $stats['medium'] ?></div>
        <div class="sub"><?= $e($t->get('admin.metric.low')) ?>: <?= (int) $stats['low'] ?></div>
    </div>
    <div class="metric tone-low">
        <div class="label"><?= $e($t->get('admin.metric.avg')) ?></div>
        <div class="value"><?= $e((string) $stats['avg_score']) ?></div>
        <div class="sub"><?= $e($t->get('admin.metric.ai')) ?>: <?= (int) $stats['ai_used'] ?></div>
    </div>
</div>

<div class="grid grid-2 mt-2">
    <div class="card">
        <h3><?= Icon::svg('chart', 20) ?> <?= $e($t->get('admin.ai.status')) ?></h3>
        <?php if ($aiConfigured): ?>
            <span class="tag tag-on"><?= $e($t->get('admin.ai.configured')) ?></span>
            <ul class="meta-list mt-2">
                <li><span class="k"><?= $e($t->get('admin.ai.provider')) ?></span><span class="v"><?= $e($aiProvider) ?></span></li>
                <li><span class="k"><?= $e($t->get('admin.ai.model')) ?></span><span class="v"><?= $e($aiModel) ?></span></li>
            </ul>
        <?php else: ?>
            <span class="tag tag-off"><?= $e($t->get('admin.ai.not_configured')) ?></span>
        <?php endif; ?>
        <p class="small muted mt-2 mb-0">
            <?= $e($t->get('admin.metric.resources')) ?>: <strong><?= (int) $resourceCount ?></strong>
        </p>
    </div>

    <div class="card">
        <h3><?= Icon::svg('chart', 20) ?> <?= $e($t->get('admin.top_signals.title')) ?></h3>
        <?php if (empty($topSignals)): ?>
            <p class="muted mb-0 small"><?= $e($t->get('admin.table.empty')) ?></p>
        <?php else: ?>
            <table class="data">
                <tbody>
                <?php foreach ($topSignals as $signal): ?>
                    <tr>
                        <td><?= $e($signal['code']) ?></td>
                        <td style="text-align:right"><strong><?= (int) $signal['count'] ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<div class="card mt-2">
    <h3><?= Icon::svg('chart', 20) ?> <?= $e($t->get('admin.recent.title')) ?> &middot; 14d</h3>
    <?php if ($maxVolume === 0): ?>
        <p class="muted small mb-0"><?= $e($t->get('admin.table.empty')) ?></p>
    <?php else: ?>
        <div class="bar-chart">
            <?php foreach ($volume as $day): ?>
                <div class="bar" style="height: <?= (int) max(4, round(($day['total'] / $maxVolume) * 100)) ?>%">
                    <span><?= (int) $day['total'] ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="mt-2">
    <h2><?= Icon::svg('list', 22) ?> <?= $e($t->get('admin.recent.title')) ?></h2>
    <table class="data">
        <thead>
            <tr>
                <th><?= $e($t->get('admin.table.reference')) ?></th>
                <th><?= $e($t->get('admin.table.date')) ?></th>
                <th><?= $e($t->get('admin.table.risk')) ?></th>
                <th><?= $e($t->get('admin.table.score')) ?></th>
                <th><?= $e($t->get('admin.table.category')) ?></th>
                <th><?= $e($t->get('admin.table.ai')) ?></th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($recent)): ?>
            <tr><td colspan="6" class="muted"><?= $e($t->get('admin.table.empty')) ?></td></tr>
        <?php else: ?>
            <?php foreach ($recent as $row): ?>
                <tr>
                    <td><?= $e($row['reference']) ?></td>
                    <td><?= $e((string) $row['created_at']) ?></td>
                    <td><span class="tag tag-<?= $e($row['risk_level']) ?>"><?= $e($t->get('result.risk.' . $row['risk_level'])) ?></span></td>
                    <td><?= (int) $row['risk_score'] ?></td>
                    <td><?= $e((string) $row['category']) ?></td>
                    <td><?= $row['ai_used'] ? '<span class="tag tag-on">AI</span>' : '<span class="tag tag-off">-</span>' ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
