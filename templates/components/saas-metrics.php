<?php
/** @var array $stats Aggregated stats from HuntAggregator */

$balance = $stats['totalBalance'] ?? 0;
$isProfit = $balance >= 0;
$huntsCount = $stats['huntsCount'] ?? 0;
$periodDays = $stats['periodDays'] ?? 0;
$periodLabel = $periodDays > 0 ? "últimos {$periodDays} dias" : "todo o histórico";
?>
<!-- 4 Battle HUD KPI Metrics Grid -->
<div class="saas-metrics-grid">
    <!-- XP / HOUR -->
    <div class="metric-card">
        <div class="metric-header">
            <span class="metric-label">EXPERIÊNCIA TOTAL (XP)</span>
            <span class="saas-badge saas-badge-primary">
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Média: <?= number_format($stats['avgXpPerHour'] ?? 0, 0, ',', '.') ?>/h
            </span>
        </div>
        <div class="metric-value" style="color: var(--pk-cyan-exp);"><?= number_format($stats['totalExperience'] ?? 0, 0, ',', '.') ?></div>
        <div class="metric-sub"><?= $huntsCount ?> hunts (<?= $stats['durationFormatted'] ?? '00h 00m' ?> em <?= $periodLabel ?>)</div>
        <div class="metric-bar-outer">
            <div class="metric-bar-fill exp" data-fill="85%"></div>
        </div>
    </div>

    <!-- BALANCE -->
    <div class="metric-card">
        <div class="metric-header">
            <span class="metric-label">BALANCE ACUMULADO</span>
            <span class="saas-badge <?= $isProfit ? 'saas-badge-success' : 'saas-badge-danger' ?>">
                <?php if ($isProfit): ?>
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    PROFIT
                <?php else: ?>
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6"/></svg>
                    WASTE
                <?php endif; ?>
            </span>
        </div>
        <div class="metric-value" style="color: <?= $isProfit ? 'var(--pk-green-hp)' : 'var(--pk-red-waste)' ?>;">
            <?= number_format($balance, 0, ',', '.') ?> <span style="font-size: 14px;">gps</span>
        </div>
        <div class="metric-sub">Média: <?= number_format($stats['avgBalancePerHour'] ?? 0, 0, ',', '.') ?> gps/h</div>
        <div class="metric-bar-outer">
            <div class="metric-bar-fill <?= $isProfit ? 'profit' : 'waste' ?>" data-fill="<?= $isProfit ? '90%' : '35%' ?>"></div>
        </div>
    </div>

    <!-- LOOT TOTAL -->
    <div class="metric-card">
        <div class="metric-header">
            <span class="metric-label">LOOT TOTAL DROPPADO</span>
            <span class="saas-badge" style="background: rgba(251, 191, 36, 0.15); color: var(--pk-yellow-gold); border-color: var(--pk-yellow-gold);">
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                DROPS
            </span>
        </div>
        <div class="metric-value" style="color: var(--pk-yellow-gold);">
            <?= number_format($stats['totalLoot'] ?? 0, 0, ',', '.') ?> <span style="font-size: 14px;">gps</span>
        </div>
        <div class="metric-sub">Média: <?= number_format($stats['avgLootPerHour'] ?? 0, 0, ',', '.') ?> gps/h</div>
        <div class="metric-bar-outer">
            <div class="metric-bar-fill gold" data-fill="75%"></div>
        </div>
    </div>

    <!-- SUPPLIES / SPENT -->
    <div class="metric-card">
        <div class="metric-header">
            <span class="metric-label">SUPPLIES / GASTOS TOTAIS</span>
            <span class="saas-badge" style="background: rgba(168, 85, 247, 0.15); color: var(--pk-purple-special); border-color: var(--pk-purple-special);">
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L5.6 15.12a2 2 0 00-1.023.547l-1.4 1.4A2 2 0 003 18.5V20a2 2 0 002 2h14a2 2 0 002-2v-1.5a2 2 0 00-.586-1.414l-1.4-1.4zM12 2v8m-4-4h8"/></svg>
                GASTO
            </span>
        </div>
        <div class="metric-value" style="color: var(--pk-purple-special);">
            <?= number_format($stats['totalSpent'] ?? 0, 0, ',', '.') ?> <span style="font-size: 14px;">gps</span>
        </div>
        <div class="metric-sub">Média: <?= number_format($stats['avgSpentPerHour'] ?? 0, 0, ',', '.') ?> gps/h</div>
        <div class="metric-bar-outer">
            <div class="metric-bar-fill purple" data-fill="50%"></div>
        </div>
    </div>
</div>
