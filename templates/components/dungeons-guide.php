<?php
use HuntAnalyzer\Support\DungeonDatabase;

$db = DungeonDatabase::getDatabase();
$dungeons = $db['dungeons'] ?? [];
?>
<!-- 2D C-Gear Dungeons Guide (By Mts Vitor) -->
<div class="saas-card" id="dungeonsGuideModule">
    <div class="saas-card-header">
        <div class="saas-card-title">
            <svg width="18" height="18" fill="none" stroke="var(--pk-cyan-exp)" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V11m0 0H9m1 0h2"/>
            </svg>
            GUIA DE DUNGEONS (24 DUNGEONS)
        </div>
        <span class="saas-badge saas-badge-primary" style="font-size: 9px;">
            CRÉDITOS: POKÉDEX PÚBLICA POKEALLIANCE (BY MTS VITOR)
        </span>
    </div>

    <!-- Quick Search Bar -->
    <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-cyan-exp); margin-bottom: 20px; padding: 14px 18px;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
            <label for="dungeonSearchInput" style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-cyan-exp);">
                PESQUISAR DUNGEON OU POKÉMON:
            </label>
            <input type="text" id="dungeonSearchInput" class="saas-character-select" placeholder="Digite para filtrar..." style="width: 320px; font-size: 13px;" oninput="filterDungeonsGrid()">
        </div>
    </div>

    <!-- Dungeons List Grid -->
    <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-border-color); padding: 20px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 14px;" id="dungeonsGrid">
            <?php foreach ($dungeons as $dg): ?>
                <div class="saas-card dungeon-item-card" style="background: #10192a; border: 1px solid var(--pk-border-color); padding: 14px;" data-search="<?= strtolower(htmlspecialchars($dg['name'] . ' ' . implode(' ', $dg['mobs']))) ?>">
                    <div style="font-family: var(--font-pixel-heading); font-size: 11px; color: var(--pk-yellow-gold); margin-bottom: 6px;">
                        <?= htmlspecialchars($dg['name']) ?>
                    </div>
                    <div style="font-family: var(--font-pixel-body); font-size: 11px; color: var(--pk-text-muted); margin-bottom: 8px;">
                        <strong>MOBS PRESENTES:</strong> <?= htmlspecialchars(implode(', ', $dg['mobs'])) ?>
                    </div>
                    <?php if (!empty($dg['location'])): ?>
                        <a href="<?= htmlspecialchars($dg['location']) ?>" target="_blank" class="saas-badge saas-badge-primary" style="text-decoration: none; font-size: 9px;">
                            VER LOCALIZAÇÃO / MAPA ↗
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
function filterDungeonsGrid() {
    const q = (document.getElementById('dungeonSearchInput')?.value || '').toLowerCase().trim();
    const cards = document.querySelectorAll('.dungeon-item-card');
    cards.forEach(c => {
        const text = c.getAttribute('data-search') || '';
        c.style.display = (q === '' || text.includes(q)) ? 'block' : 'none';
    });
}
</script>
