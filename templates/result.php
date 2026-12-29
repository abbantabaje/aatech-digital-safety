<?php
/**
 * Analysis result page.
 *
 * @var \AATech\I18n $t
 * @var \AATech\AnalysisResult $result
 * @var string $reference
 * @var bool $aiConfigured
 */

use AATech\Icon;
use AATech\Security;

$base = '.';
$e    = static fn (?string $v): string => Security::e($v);

$level      = $result->riskLevel;
$aiSignals  = $result->aiSignals();
$ruleSignals = $result->heuristicSignals();
$fillClass  = 'score-fill-' . ($level === 'unknown' ? 'low' : $level);
?>
<section class="container">
    <p class="small muted"><a href="analyze.php">&larr; <?= $e($t->get('result.cta.tryagain')) ?></a></p>
    <h1><?= Icon::svg('chart', 28) ?> <?= $e($t->get('result.title')) ?></h1>

    <div class="card">
        <div class="result-head">
            <span class="risk-badge risk-<?= $e($level) ?>">
                <?= Icon::svg($level === 'high' ? 'alert' : ($level === 'medium' ? 'info' : 'check'), 22) ?>
                <?= $e($t->get('result.risk.' . $level)) ?>
            </span>
            <div style="flex:1;min-width:260px">
                <div class="mb-1">
                    <strong><?= $e($t->get('result.score_label')) ?>:</strong>
                    <?= (int) $result->riskScore ?> / 100
                </div>
                <div class="score-meter" role="img"
                     aria-label="<?= $e($t->get('result.score_label')) ?> <?= (int) $result->riskScore ?>">
                    <span class="<?= $e($fillClass) ?>" style="width: <?= (int) $result->riskScore ?>%"></span>
                </div>
            </div>
        </div>

        <ul class="meta-list mt-2">
            <li>
                <span class="k"><?= $e($t->get('result.reference')) ?></span>
                <span class="v"><?= $e($reference) ?></span>
            </li>
            <li>
                <span class="k"><?= $e($t->get('result.category')) ?></span>
                <span class="v"><?= $e($t->get('result.category.' . $result->category)) ?></span>
            </li>
            <li>
                <span class="k"><?= $e($t->get('result.is_scam')) ?></span>
                <span class="v"><?= $e($result->isScam ? $t->get('common.yes') : $t->get('common.no')) ?></span>
            </li>
        </ul>
    </div>

    <div class="grid grid-2 mt-2">
        <div class="card">
            <h3><?= Icon::svg('info', 20) ?> <?= $e($t->get('result.summary_label')) ?></h3>
            <p class="mb-0"><?= $e($result->summary) ?></p>
        </div>
        <div class="card">
            <h3><?= Icon::svg('check', 20) ?> <?= $e($t->get('result.advice_label')) ?></h3>
            <p class="mb-0"><?= $e($result->advice) ?></p>
        </div>
    </div>

    <!-- AI status ----------------------------------------------------------- -->
    <div class="card mt-2">
        <h3><?= Icon::svg('chart', 20) ?> <?= $e($t->get('result.breakdown.title')) ?></h3>
        <?php if ($result->aiAvailable): ?>
            <div class="alert alert-info mb-1">
                <?= Icon::svg('info', 16) ?>
                <?= $e($t->get('result.ai.available_note', [
                    'provider' => (string) $result->aiProvider,
                    'model'    => (string) $result->aiModel,
                    'latency'  => (string) $result->aiLatencyMs,
                ])) ?>
            </div>
            <ul class="meta-list">
                <li>
                    <span class="k"><?= $e($t->get('result.breakdown.ai')) ?></span>
                    <span class="v"><?= (int) $result->aiScore ?> / 100</span>
                </li>
                <li>
                    <span class="k"><?= $e($t->get('result.breakdown.rules')) ?></span>
                    <span class="v"><?= (int) $result->heuristicScore ?> / 100</span>
                </li>
            </ul>
        <?php else: ?>
            <div class="alert alert-warning mb-1">
                <?= Icon::svg('alert', 16) ?>
                <?= $e($t->get('result.ai.unavailable_note')) ?>
                <?php if ($result->aiError !== null): ?>
                    <br><small><strong><?= $e($t->get('result.ai.reason')) ?>:</strong> <?= $e($result->aiError) ?></small>
                <?php endif; ?>
            </div>
            <ul class="meta-list">
                <li>
                    <span class="k"><?= $e($t->get('result.breakdown.rules_only')) ?></span>
                    <span class="v"><?= (int) $result->heuristicScore ?> / 100</span>
                </li>
            </ul>
        <?php endif; ?>
    </div>

    <!-- Signals ------------------------------------------------------------- -->
    <h2 class="section-title mt-3"><?= Icon::svg('alert', 24) ?> <?= $e($t->get('result.signals.title')) ?></h2>

    <?php if ($result->signals === []): ?>
        <div class="card"><p class="muted mb-0"><?= $e($t->get('result.signals.none')) ?></p></div>
    <?php endif; ?>

    <?php if ($aiSignals !== []): ?>
        <div class="signal-group">
            <h3><span class="pill pill-ai"><?= $e($t->get('result.ai.badge')) ?></span> <?= $e($t->get('result.ai.heading')) ?></h3>
            <ul class="signal-list">
                <?php foreach ($aiSignals as $signal): ?>
                    <li class="signal sev-<?= $e($signal['severity']) ?>">
                        <div class="signal-body">
                            <div class="signal-title">
                                <?= $e($signal['label']) ?>
                                <span class="sev-tag <?= $e($signal['severity']) ?>"><?= $e($signal['severity']) ?></span>
                            </div>
                            <?php if ($signal['explanation'] !== ''): ?>
                                <p class="signal-desc"><?= $e($signal['explanation']) ?></p>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php if ($ruleSignals !== []): ?>
        <div class="signal-group">
            <h3><span class="pill pill-rule"><?= $e($t->get('result.heuristic.badge')) ?></span> <?= $e($t->get('result.heuristic.heading')) ?></h3>
            <ul class="signal-list">
                <?php foreach ($ruleSignals as $signal): ?>
                    <li class="signal sev-<?= $e($signal['severity']) ?>">
                        <div class="signal-body">
                            <div class="signal-title">
                                <?= $e($signal['label']) ?>
                                <span class="sev-tag <?= $e($signal['severity']) ?>"><?= $e($signal['severity']) ?></span>
                            </div>
                            <?php if ($signal['explanation'] !== ''): ?>
                                <p class="signal-desc"><?= $e($signal['explanation']) ?></p>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="alert alert-info mt-3">
        <?= Icon::svg('info', 16) ?> <?= $e($t->get('result.disclaimer')) ?>
    </div>

    <div class="hero-actions">
        <a class="btn btn-primary" href="analyze.php"><?= Icon::svg('search', 18) ?> <?= $e($t->get('result.cta.tryagain')) ?></a>
        <a class="btn btn-secondary" href="resources.php"><?= Icon::svg('book', 18) ?> <?= $e($t->get('result.cta.resources')) ?></a>
    </div>
</section>
