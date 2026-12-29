<?php
/**
 * Admin: single analysis detail.
 *
 * @var \AATech\I18n $t
 * @var array $analysis
 * @var array $signals
 */

use AATech\Icon;
use AATech\Security;

$e = static fn (?string $v): string => Security::e($v);
?>
<div class="admin-head">
    <div>
        <h1><?= Icon::svg('eye', 26) ?> <?= $e($t->get('admin.detail.title')) ?></h1>
        <p><?= $e((string) $analysis['reference']) ?></p>
    </div>
    <a class="btn btn-secondary btn-sm" href="submissions.php"><?= $e($t->get('common.back')) ?></a>
</div>

<div class="grid grid-2">
    <div class="card">
        <h3><?= Icon::svg('info', 20) ?> Metadata</h3>
        <ul class="meta-list">
            <li><span class="k"><?= $e($t->get('admin.table.reference')) ?></span><span class="v"><?= $e((string) $analysis['reference']) ?></span></li>
            <li><span class="k"><?= $e($t->get('admin.table.date')) ?></span><span class="v"><?= $e((string) $analysis['created_at']) ?></span></li>
            <li><span class="k"><?= $e($t->get('admin.table.lang')) ?></span><span class="v"><?= $e(strtoupper((string) $analysis['lang'])) ?></span></li>
            <li><span class="k"><?= $e($t->get('admin.table.risk')) ?></span><span class="v"><span class="tag tag-<?= $e($analysis['risk_level']) ?>"><?= $e($t->get('result.risk.' . $analysis['risk_level'])) ?></span></span></li>
            <li><span class="k"><?= $e($t->get('admin.table.score')) ?></span><span class="v"><?= (int) $analysis['risk_score'] ?></span></li>
            <li><span class="k"><?= $e($t->get('admin.table.category')) ?></span><span class="v"><?= $e((string) $analysis['category']) ?></span></li>
            <li><span class="k"><?= $e($t->get('admin.table.ai')) ?></span><span class="v"><?= $analysis['ai_used'] ? $e((string) $analysis['ai_provider']) . ' / ' . $e((string) $analysis['ai_model']) : '-' ?></span></li>
            <li><span class="k">Content hash</span><span class="v small"><?= $e(substr((string) $analysis['content_sha256'], 0, 24)) ?>…</span></li>
        </ul>
        <?php if ($analysis['ai_error'] !== null): ?>
            <div class="alert alert-warning mt-2 mb-0 small"><?= $e((string) $analysis['ai_error']) ?></div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3><?= Icon::svg('lock', 20) ?> <?= $e($t->get('admin.detail.raw')) ?></h3>
        <?php if (!empty($analysis['raw_stored']) && $analysis['raw_content'] !== null): ?>
            <pre style="white-space:pre-wrap;word-break:break-word;background:#f7faf9;padding:14px;border-radius:10px;border:1px solid var(--line);font-size:.85rem"><?= $e((string) $analysis['raw_content']) ?></pre>
        <?php else: ?>
            <p class="muted small mb-0"><?= $e($t->get('admin.detail.raw.none')) ?></p>
        <?php endif; ?>
    </div>
</div>

<div class="card mt-2">
    <h3><?= Icon::svg('alert', 20) ?> <?= $e($t->get('result.signals.title')) ?></h3>
    <?php if (empty($signals)): ?>
        <p class="muted mb-0 small"><?= $e($t->get('result.signals.none')) ?></p>
    <?php else: ?>
        <table class="data">
            <thead>
                <tr>
                    <th>Source</th><th>Code</th><th>Severity</th><th>Weight</th><th>Detail</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($signals as $signal): ?>
                <tr>
                    <td><span class="pill <?= $signal['source'] === 'ai' ? 'pill-ai' : 'pill-rule' ?>"><?= $e($signal['source']) ?></span></td>
                    <td><?= $e((string) $signal['code']) ?></td>
                    <td><span class="sev-tag <?= $e($signal['severity']) ?>"><?= $e($signal['severity']) ?></span></td>
                    <td><?= (int) $signal['weight'] ?></td>
                    <td><?= $e((string) $signal['detail']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
