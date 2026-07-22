<?php
/** @var array $kills Array of CreatureKill objects */
?>
<div class="pk-box">
    <div class="pk-box-header">
        <span class="font-pixel-title" style="color: #fff; font-size: 13px;">👾 POKÉDEX / CRIATURAS DERROTADAS</span>
        <span class="pk-badge"><?= count($kills ?? []) ?> ESPÉCIES</span>
    </div>

    <div class="pokedex-list">
        <?php if (empty($kills)): ?>
            <div style="text-align: center; color: var(--pk-text-muted); padding: 20px;">
                Nenhuma criatura registrada nesta sessão.
            </div>
        <?php else: ?>
            <?php foreach ($kills as $kill): ?>
                <div class="pokedex-item">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="font-size: 16px;">👾</span>
                        <div>
                            <div class="pokedex-name"><?= htmlspecialchars($kill->name ?? $kill->race ?? 'Desconhecido') ?></div>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <div class="pokedex-count">x<?= number_format($kill->count ?? 0, 0, ',', '.') ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
