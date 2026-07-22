<?php
/** @var \HuntAnalyzer\Models\Character $character */
/** @var \HuntAnalyzer\Models\Hunt $hunt */
?>
<div class="trainer-card-wrapper pk-box">
    <div class="trainer-avatar-box">
        ⚔️
    </div>
    <div class="trainer-info">
        <h2><?= htmlspecialchars($character->name ?? 'Desconhecido') ?></h2>
        <div class="subtitle font-pixel-title">
            SLUG: <?= htmlspecialchars($character->slug ?? 'n-a') ?> &bull; DURAÇÃO: <?= htmlspecialchars($hunt->duration ?? '00:00:00') ?>
        </div>
    </div>
    <div style="text-align: right;">
        <div class="pk-badge font-pixel-number" style="font-size: 16px; padding: 4px 12px;">
            ID: #<?= substr($hunt->id ?? '000000', 0, 8) ?>
        </div>
    </div>
</div>
