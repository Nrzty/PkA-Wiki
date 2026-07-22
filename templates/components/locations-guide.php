<?php
use HuntAnalyzer\Support\LocationDatabase;

$locations = LocationDatabase::getLocations();
?>
<!-- 2D C-Gear Pokémon Hunting Locations Guide (By Mts Vitor) -->
<div class="saas-card" id="locationsGuideModule">
    <div class="saas-card-header">
        <div class="saas-card-title">
            <svg width="18" height="18" fill="none" stroke="var(--pk-cyan-exp)" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            GUIA DE LOCALIZAÇÕES DE CAÇA (426 POKÉMONS)
        </div>
        <span class="saas-badge saas-badge-primary" style="font-size: 9px;">
            CRÉDITOS: POKÉDEX PÚBLICA POKEALLIANCE (BY MTS VITOR)
        </span>
    </div>

    <!-- Filter Buttons & Search Container -->
    <div class="saas-card"
        style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-cyan-exp); margin-bottom: 20px; padding: 18px;">

        <!-- Category Filter Buttons -->
        <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 16px; align-items: center;">
            <span
                style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-text-muted); margin-right: 4px;">FILTRAR
                RESPAWN:</span>
            <button type="button" class="saas-btn saas-btn-primary loc-filter-btn active" data-filter="all"
                onclick="setRespawnFilter('all')">
                TODOS OS RESPAWNS
            </button>
            <button type="button" class="saas-btn saas-btn-secondary loc-filter-btn" data-filter="wildscape"
                onclick="setRespawnFilter('wildscape')">
                SÓ WILDSCAPE (150+)
            </button>
            <button type="button" class="saas-btn saas-btn-secondary loc-filter-btn" data-filter="hoenn"
                onclick="setRespawnFilter('hoenn')">
                SÓ HOENN / TUBOS (350+)
            </button>
            <button type="button" class="saas-btn saas-btn-secondary loc-filter-btn" data-filter="normal"
                onclick="setRespawnFilter('normal')">
                SÓ NORMAL
            </button>
        </div>

        <!-- Search Bar (Label & Input Tightly Joined Together) -->
        <div style="display: flex; align-items: center; justify-content: flex-start; gap: 10px; flex-wrap: wrap;">
            <label for="locationSearchInput"
                style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-cyan-exp); white-space: nowrap;">
                PESQUISAR POKÉMON:
            </label>
            <input type="text" id="locationSearchInput" class="saas-character-select" placeholder="Digite ex: Charizard"
                style="width: 320px; font-size: 14px;" oninput="onLocationSearchInput()">
        </div>
    </div>

    <!-- 9 Pokémons Cards Grid (Symmetrical 3 Columns x 3 Rows) -->
    <div id="locationsCardGrid"
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; margin-bottom: 20px;">
        <!-- Rendered via JS pagination -->
    </div>

    <!-- Pagination Controls (9 per page) -->
    <div class="saas-card"
        style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-border-color); padding: 14px 20px; display: flex; align-items: center; justify-content: space-between;">
        <button type="button" id="prevPageBtn" class="saas-btn saas-btn-secondary" onclick="changeLocPage(-1)">
            ← ANTERIOR
        </button>

        <div id="pageInfoBadge" class="saas-badge saas-badge-primary"
            style="font-size: 12px; font-family: var(--font-pixel-heading);">
            PÁGINA 1 DE 48 (9 POKÉMONS POR PÁGINA)
        </div>

        <button type="button" id="nextPageBtn" class="saas-btn saas-btn-secondary" onclick="changeLocPage(1)">
            PRÓXIMA →
        </button>
    </div>
</div>

<script>
    const allLocationsData = <?= json_encode($locations, JSON_UNESCAPED_UNICODE) ?>;

    let currentLocPage = 1;
    const itemsPerPage = 9; // Symmetrical 3 Columns x 3 Rows
    let currentRespawnFilter = 'all';
    let currentLocQuery = '';

    function setRespawnFilter(filterType) {
        currentRespawnFilter = filterType;
        currentLocPage = 1;

        document.querySelectorAll('.loc-filter-btn').forEach(btn => {
            if (btn.getAttribute('data-filter') === filterType) {
                btn.className = 'saas-btn saas-btn-primary loc-filter-btn active';
            } else {
                btn.className = 'saas-btn saas-btn-secondary loc-filter-btn';
            }
        });

        renderLocationsPage();
    }

    function onLocationSearchInput() {
        currentLocQuery = (document.getElementById('locationSearchInput')?.value || '').toLowerCase().trim();
        currentLocPage = 1;
        renderLocationsPage();
    }

    function getFilteredLocations() {
        return allLocationsData.filter(loc => {
            // Text Search Filter
            const matchesQuery = currentLocQuery === '' || loc.pokemon.toLowerCase().includes(currentLocQuery);

            // Respawn Category Filter
            let matchesCategory = true;
            if (currentRespawnFilter === 'wildscape') {
                matchesCategory = loc.wildscape && loc.wildscape.length > 0;
            } else if (currentRespawnFilter === 'hoenn') {
                matchesCategory = loc.hoenn && loc.hoenn.length > 0;
            } else if (currentRespawnFilter === 'normal') {
                matchesCategory = loc.normal && loc.normal.length > 0;
            }

            return matchesQuery && matchesCategory;
        });
    }

    function changeLocPage(dir) {
        const filtered = getFilteredLocations();
        const totalPages = Math.max(1, Math.ceil(filtered.length / itemsPerPage));
        const newPage = currentLocPage + dir;
        if (newPage >= 1 && newPage <= totalPages) {
            currentLocPage = newPage;
            renderLocationsPage();
        }
    }

    function renderLocationsPage() {
        const filtered = getFilteredLocations();
        const totalPages = Math.max(1, Math.ceil(filtered.length / itemsPerPage));

        if (currentLocPage > totalPages) currentLocPage = totalPages;

        const startIdx = (currentLocPage - 1) * itemsPerPage;
        const pageItems = filtered.slice(startIdx, startIdx + itemsPerPage);

        const grid = document.getElementById('locationsCardGrid');
        if (!grid) return;

        if (pageItems.length === 0) {
            grid.innerHTML = `
            <div class="saas-card" style="grid-column: 1 / -1; text-align: center; padding: 40px; background: var(--pk-bg-card-inner);">
                <div style="font-family: var(--font-pixel-heading); color: var(--pk-text-muted); font-size: 12px;">
                    NENHUM POKÉMON ENCONTRADO PARA ESTES FILTROS
                </div>
            </div>
        `;
        } else {
            grid.innerHTML = pageItems.map(loc => {
                let normalBtn = loc.normal
                    ? `<a href="${loc.normal}" target="_blank" class="saas-badge saas-badge-primary" style="text-decoration: none; font-size: 10px; padding: 5px 10px; display: inline-block;">RESPAWN NORMAL ↗</a>`
                    : `<span style="color: var(--pk-text-muted); font-size: 11px;">Sem Respawn Normal</span>`;

                let wildscapeBtn = loc.wildscape
                    ? `<a href="${loc.wildscape}" target="_blank" class="saas-badge saas-badge-success" style="text-decoration: none; font-size: 10px; padding: 5px 10px; display: inline-block; background: rgba(16, 185, 129, 0.15); color: var(--pk-green-hp); border: 1px solid var(--pk-green-hp);">SÓ WILDSCAPE (150+) ↗</a>`
                    : `<span style="color: var(--pk-text-muted); font-size: 11px;">Sem Wildscape</span>`;

                let hoennBtn = loc.hoenn
                    ? `<a href="${loc.hoenn}" target="_blank" class="saas-badge saas-badge-primary" style="text-decoration: none; font-size: 10px; padding: 5px 10px; display: inline-block; background: rgba(245, 158, 11, 0.15); color: var(--pk-yellow-gold); border: 1px solid var(--pk-yellow-gold);">HOENN / TUBOS (350+) ↗</a>`
                    : `<span style="color: var(--pk-text-muted); font-size: 11px;">Sem Hoenn/Tubos</span>`;

                return `
                <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-border-color); padding: 16px; display: flex; flex-direction: column; justify-content: space-between;">
                    <div>
                        <div style="font-family: var(--font-pixel-heading); font-size: 13px; color: var(--pk-yellow-gold); margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between;">
                            <span>${loc.pokemon}</span>
                            <span class="saas-badge saas-badge-primary" style="font-size: 8px;">MAPAS</span>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 8px;">
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <span style="font-size: 11px; color: var(--pk-text-muted); font-family: var(--font-pixel-body);">Normal:</span>
                                ${normalBtn}
                            </div>
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <span style="font-size: 11px; color: var(--pk-text-muted); font-family: var(--font-pixel-body);">Wildscape:</span>
                                ${wildscapeBtn}
                            </div>
                            <div style="display: flex; align-items: center; justify-content: space-between;">
                                <span style="font-size: 11px; color: var(--pk-text-muted); font-family: var(--font-pixel-body);">Hoenn:</span>
                                ${hoennBtn}
                            </div>
                        </div>
                    </div>
                </div>
            `;
            }).join('');
        }

        // Update Pagination UI
        const pageBadge = document.getElementById('pageInfoBadge');
        if (pageBadge) {
            pageBadge.innerText = `PÁGINA ${currentLocPage} DE ${totalPages} (${filtered.length} POKÉMONS)`;
        }

        const prevBtn = document.getElementById('prevPageBtn');
        const nextBtn = document.getElementById('nextPageBtn');

        if (prevBtn) prevBtn.disabled = (currentLocPage <= 1);
        if (nextBtn) nextBtn.disabled = (currentLocPage >= totalPages);
    }

    document.addEventListener('DOMContentLoaded', renderLocationsPage);
</script>