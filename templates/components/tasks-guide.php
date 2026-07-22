<?php
use HuntAnalyzer\Support\DungeonDatabase;

$db = DungeonDatabase::getDatabase();
$hazardTasks = $db['hazardTasks'] ?? [];
?>
<!-- 2D C-Gear Hazard Tasks Guide (By Mts Vitor) -->
<div class="saas-card" id="tasksGuideModule">
    <div class="saas-card-header">
        <div class="saas-card-title">
            <svg width="18" height="18" fill="none" stroke="var(--pk-yellow-gold)" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
            </svg>
            GUIA DE HAZARD TASKS & NPCS
        </div>
        <span class="saas-badge saas-badge-primary" style="font-size: 9px;">
            CRÉDITOS: POKÉDEX PÚBLICA POKEALLIANCE (BY MTS VITOR)
        </span>
    </div>

    <!-- Quick Search Bar -->
    <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-yellow-gold); margin-bottom: 20px; padding: 14px 18px;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <label for="taskSearchInput" style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-yellow-gold);">
                PESQUISAR TASK OU NPC:
            </label>
            <input type="text" id="taskSearchInput" class="saas-character-select" placeholder="Digite para filtrar..." style="width: 320px; font-size: 13px;" oninput="filterTasksTable()">
        </div>
    </div>

    <!-- Hazard Tasks Table -->
    <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-border-color); padding: 20px;">
        <div style="overflow-x: auto;">
            <table class="saas-table">
                <thead>
                    <tr>
                        <th>NPC</th>
                        <th>TAREFA / META DE KILLS</th>
                        <th>LOCALIZAÇÃO DO NPC</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($hazardTasks as $hz): ?>
                        <tr class="task-row" data-search="<?= strtolower(htmlspecialchars($hz['npc'] . ' ' . $hz['task'])) ?>">
                            <td style="font-weight: bold; color: var(--pk-cyan-exp); font-size: 13px;"><?= htmlspecialchars($hz['npc']) ?></td>
                            <td style="color: var(--pk-text-heading); font-size: 13px;"><?= htmlspecialchars($hz['task']) ?></td>
                            <td>
                                <?php if (!empty($hz['location'])): ?>
                                    <a href="<?= htmlspecialchars($hz['location']) ?>" target="_blank" class="saas-badge saas-badge-primary" style="text-decoration: none; font-size: 9px;">
                                        VER LOCALIZAÇÃO ↗
                                    </a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function filterTasksTable() {
    const q = (document.getElementById('taskSearchInput')?.value || '').toLowerCase().trim();
    const rows = document.querySelectorAll('.task-row');
    rows.forEach(r => {
        const text = r.getAttribute('data-search') || '';
        r.style.display = (q === '' || text.includes(q)) ? 'table-row' : 'none';
    });
}
</script>
