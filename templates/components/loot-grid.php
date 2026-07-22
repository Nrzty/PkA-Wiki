<?php
/** @var array $items Array of LootItem objects */
?>
<div class="pk-box">
    <div class="pk-box-header">
        <span class="font-pixel-title" style="color: #fff; font-size: 13px;">🎒 MOCHILA DE LOOT (BAG ITEMS)</span>
        <span class="pk-badge" style="background: var(--pk-yellow-gold); color: #000; font-weight: bold;">
            <?= count($items ?? []) ?> TIPOS
        </span>
    </div>

    <div class="bag-grid">
        <?php if (empty($items)): ?>
            <div style="grid-column: 1 / -1; text-align: center; color: var(--pk-text-muted); padding: 20px;">
                Nenhum item de loot nesta sessão.
            </div>
        <?php else: ?>
            <?php foreach ($items as $item): ?>
                <div class="bag-item-card">
                    <div class="bag-item-qty">x<?= $item->count ?? 1 ?></div>
                    <div class="bag-item-name"><?= htmlspecialchars($item->itemName ?? $item->name ?? 'Item') ?></div>
                    <div style="margin-top: 8px;">
                        <div class="bag-item-value"><?= number_format($item->totalValue ?? 0, 0, ',', '.') ?> gps</div>
                        <div style="font-size: 10px; color: var(--pk-text-dim);">
                            méd: <?= number_format($item->avgValue ?? 0, 0, ',', '.') ?> / un
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
