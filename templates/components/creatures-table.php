<?php
/** @var array $kills */
?>
<div class="saas-card">
    <div class="saas-card-header">
        <div class="saas-card-title">
            <svg width="16" height="16" fill="none" stroke="var(--pk-cyan-exp)" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2a10 10 0 100 20 10 10 0 000-20zm0 18a8 8 0 110-16 8 8 0 010 16zm0-10a2 2 0 100-4 2 2 0 000 4z"/></svg>
            Criaturas Derrotadas (Abates)
        </div>
        <span class="saas-badge saas-badge-primary"><?= count($kills ?? []) ?> Espécies</span>
    </div>

    <div class="saas-table-wrapper">
        <table class="saas-table">
            <thead>
                <tr>
                    <th>Criatura / Raça</th>
                    <th>Quantidade Abatida</th>
                    <th>Participação (%)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($kills)): ?>
                    <tr>
                        <td colspan="3" style="text-align: center; color: var(--pk-text-muted); padding: 24px;">
                            Nenhuma criatura registrada nesta sessão ou período.
                        </td>
                    </tr>
                <?php else: 
                    $totalKillsCount = array_sum(array_map(fn($k) => $k->kills ?? $k->count ?? 0, $kills));
                    foreach ($kills as $kill): 
                        $cnt = $kill->kills ?? $kill->count ?? 0;
                        $pct = $totalKillsCount > 0 ? round(($cnt / $totalKillsCount) * 100, 1) : 0;
                        $name = $kill->creatureName ?? $kill->name ?? $kill->race ?? 'Desconhecido';
                ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px; font-weight: 600; color: var(--pk-text-heading);">
                                <svg width="14" height="14" fill="none" stroke="var(--pk-cyan-exp)" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 2a10 10 0 100 20 10 10 0 000-20zm0 18a8 8 0 110-16 8 8 0 010 16zm0-10a2 2 0 100-4 2 2 0 000 4z"/></svg>
                                <?= htmlspecialchars($name) ?>
                            </div>
                        </td>
                        <td>
                            <span style="font-family: var(--font-pixel-numbers); font-size: 16px; font-weight: 600; color: var(--pk-yellow-gold);">
                                <?= number_format($cnt, 0, ',', '.') ?>
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="flex: 1; height: 6px; background: #141e30; border-radius: 2px; overflow: hidden;">
                                    <div style="height: 100%; width: <?= $pct ?>%; background: var(--pk-cyan-exp);"></div>
                                </div>
                                <span style="font-family: var(--font-pixel-numbers); font-size: 14px; font-weight: 600; color: var(--pk-text-muted); width: 40px; text-align: right;">
                                    <?= $pct ?>%
                                </span>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
