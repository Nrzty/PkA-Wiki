<?php
use HuntAnalyzer\Support\DungeonDatabase;

$db = DungeonDatabase::getDatabase();
$gyms = $db['gyms'] ?? [];
?>
<!-- 2D C-Gear Gyms Guide (By Mts Vitor) -->
<div class="saas-card" id="gymsGuideModule">
    <div class="saas-card-header">
        <div class="saas-card-title">
            <svg width="18" height="18" fill="none" stroke="var(--pk-green-hp)" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            TASKS & REQUISITOS DE GINÁSIOS (LVL 250+)
        </div>
        <span class="saas-badge saas-badge-primary" style="font-size: 9px;">
            CRÉDITOS: POKÉDEX PÚBLICA POKEALLIANCE (BY MTS VITOR)
        </span>
    </div>

    <!-- Info Banner -->
    <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-green-hp); margin-bottom: 20px; padding: 14px 18px;">
        <div style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-green-hp); margin-bottom: 4px;">
            INFORMAÇÕES DE ACESSO AOS GINÁSIOS:
        </div>
        <ul style="font-family: var(--font-pixel-body); font-size: 11px; color: var(--pk-text-muted); list-style: disc; margin-left: 18px;">
            <li>É necessário ser nível 250+ no personagem.</li>
            <li>Para iniciar qualquer task de ginásio, fale com o NPC Alfred na entrada de cada cidade.</li>
        </ul>
    </div>

    <!-- Gym Tasks Table -->
    <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-border-color); padding: 20px;">
        <div style="overflow-x: auto;">
            <table class="saas-table">
                <thead>
                    <tr>
                        <th>CIDADE DO GINÁSIO</th>
                        <th>TASK PRÉ-REQUISITO #1</th>
                        <th>TASK PRÉ-REQUISITO #2</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($gyms as $gym): ?>
                        <tr>
                            <td style="font-weight: bold; color: var(--pk-green-hp); font-size: 13px;"><?= htmlspecialchars($gym['city']) ?></td>
                            <td style="color: var(--pk-text-heading); font-size: 13px;"><?= htmlspecialchars($gym['task1']) ?></td>
                            <td style="color: var(--pk-text-heading); font-size: 13px;"><?= htmlspecialchars($gym['task2']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
