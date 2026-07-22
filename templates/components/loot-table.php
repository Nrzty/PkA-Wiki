<?php
/** @var array $items */
?>
<div class="saas-card">
    <div class="saas-card-header">
        <div class="saas-card-title">
            <svg width="16" height="16" fill="none" stroke="var(--pk-yellow-gold)" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            Itens Dropados (Loot Detailed)
        </div>
        <input type="text" id="lootSearchInput" placeholder="Filtrar item..." class="saas-character-select" style="width: 150px; padding: 4px 8px; font-size: 11px;">
    </div>

    <div class="saas-table-wrapper" style="max-height: 420px; overflow-y: auto;">
        <table class="saas-table" id="lootTable">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qtd</th>
                    <th>Valor Médio</th>
                    <th>Total Acumulado</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($items)): ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--pk-text-muted); padding: 24px;">
                            Nenhum item coletado nesta sessão.
                        </td>
                    </tr>
                <?php else: 
                    foreach ($items as $item): 
                ?>
                    <tr class="loot-row">
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px; font-weight: 600; color: var(--pk-text-heading);" class="item-name">
                                <svg width="14" height="14" fill="none" stroke="var(--pk-yellow-gold)" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                <?= htmlspecialchars($item->itemName ?? $item->name ?? 'Item') ?>
                            </div>
                        </td>
                        <td>
                            <span class="saas-badge" style="background: rgba(255, 255, 255, 0.05); color: var(--pk-text-heading); border-color: var(--pk-border-color);">
                                x<?= $item->count ?? 1 ?>
                            </span>
                        </td>
                        <td>
                            <span style="font-family: var(--font-pixel-numbers); font-size: 14px; color: var(--pk-text-body);">
                                <?= number_format($item->avgValue ?? 0, 0, ',', '.') ?> gps
                            </span>
                        </td>
                        <td>
                            <span style="font-family: var(--font-pixel-numbers); font-size: 16px; font-weight: 700; color: var(--pk-yellow-gold);">
                                <?= number_format($item->totalValue ?? 0, 0, ',', '.') ?> gps
                            </span>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
