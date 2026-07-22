<?php
/** @var \HuntAnalyzer\Models\Hunt $hunt */

$balance = $hunt->balance ?? 0;
$isProfit = $balance >= 0;
$balanceClass = $isProfit ? 'profit' : 'waste';
?>
<div class="pk-box">
    <div class="pk-box-header">
        <span class="font-pixel-title" style="color: #fff; font-size: 13px;">📊 BATTLE METRICS (BARRAS DE STATUS)</span>
        <span class="pk-badge">LIVE BATTLE</span>
    </div>

    <!-- XP BAR -->
    <div class="stat-bar-container">
        <div class="stat-bar-label">
            <span style="color: var(--pk-cyan-exp);">EXPERIÊNCIA TOTAL (XP)</span>
            <span class="font-pixel-number" style="font-size: 18px; color: var(--pk-cyan-exp);">
                <?= number_format($hunt->totalExperience ?? 0, 0, ',', '.') ?> (<?= number_format($hunt->xpPerHour ?? 0, 0, ',', '.') ?> XP/h)
            </span>
        </div>
        <div class="stat-bar-outer">
            <div class="stat-bar-fill exp" data-fill="85%"></div>
        </div>
    </div>

    <!-- BALANCE / HP BAR -->
    <div class="stat-bar-container">
        <div class="stat-bar-label">
            <span style="color: <?= $isProfit ? 'var(--pk-green-hp)' : 'var(--pk-red-waste)' ?>;">
                BALANCE DA HUNT (<?= $isProfit ? 'LUCRO' : 'PREJUÍZO' ?>)
            </span>
            <span class="font-pixel-number" style="font-size: 18px; color: <?= $isProfit ? 'var(--pk-green-hp)' : 'var(--pk-red-waste)' ?>;">
                <?= number_format($balance, 0, ',', '.') ?> GPS (<?= number_format($hunt->balancePerHour ?? 0, 0, ',', '.') ?>/h)
            </span>
        </div>
        <div class="stat-bar-outer">
            <div class="stat-bar-fill <?= $balanceClass ?>" data-fill="<?= $isProfit ? '100%' : '40%' ?>"></div>
        </div>
    </div>

    <!-- LOOT & SPENT COMPACT -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 16px;">
        <div style="background: var(--pk-bg-card-inner); padding: 10px; border: 1px solid #1e2942;">
            <div class="font-pixel-title" style="font-size: 11px; color: var(--pk-yellow-gold);">LOOT TOTAL</div>
            <div class="font-pixel-number" style="font-size: 22px; color: var(--pk-yellow-gold);">
                <?= number_format($hunt->loot ?? 0, 0, ',', '.') ?> gps
            </div>
        </div>
        <div style="background: var(--pk-bg-card-inner); padding: 10px; border: 1px solid #1e2942;">
            <div class="font-pixel-title" style="font-size: 11px; color: var(--pk-red-waste);">SUPPLIES / SPENT</div>
            <div class="font-pixel-number" style="font-size: 22px; color: var(--pk-red-waste);">
                <?= number_format($hunt->spent ?? 0, 0, ',', '.') ?> gps
            </div>
        </div>
    </div>
</div>
