<?php
use HuntAnalyzer\Support\BrokeTracker;

/** @var array $importedShinies */
$importedShinies = $importedShinies ?? [];
$allShinyTiersMap = BrokeTracker::getShinyTiersMap();
?>
<!-- 2D C-Gear Brokes Tracker & Shiny Catch Estimator (By Mts Vitor) -->
<div class="saas-card" id="brokesTrackerModule">
    <div class="saas-card-header">
        <div class="saas-card-title">
            <svg width="18" height="18" fill="none" stroke="var(--pk-cyan-exp)" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            RASTREADOR DE BROKES & ESTIMATIVA DE CATCH
        </div>
        <span class="saas-badge saas-badge-primary" style="font-size: 9px;">
            CRÉDITOS: POKÉDEX PÚBLICA POKEALLIANCE (BY MTS VITOR)
        </span>
    </div>

    <!-- Imported JSON Shinies Banner -->
    <?php if (!empty($importedShinies)): ?>
        <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-cyan-exp); margin-bottom: 20px; padding: 14px 18px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
                <span class="font-pixel-title" style="color: var(--pk-cyan-exp); font-size: 11px;">
                    SHINIES ENCONTRADOS NAS SUAS HUNTS IMPORTADAS (JSON)
                </span>
                <span class="saas-badge saas-badge-success" style="font-size: 9px;">
                    SELEÇÃO AUTOMÁTICA DE TIER
                </span>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                <?php foreach ($importedShinies as $shiny): ?>
                    <button type="button" class="saas-btn saas-btn-secondary" style="font-size: 11px; padding: 6px 12px;" onclick="selectImportedShiny('<?= htmlspecialchars($shiny['name']) ?>', '<?= htmlspecialchars($shiny['tier']) ?>', <?= (int)$shiny['totalKills'] ?>)">
                        <?= htmlspecialchars($shiny['name']) ?> (<?= strtoupper($shiny['tier']) ?>): <?= (int)$shiny['totalKills'] ?> encontros
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Brokes Form Inputs (Clean 3 Columns: Database Select, Tier Select, Brokes Input) -->
    <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-border-color); margin-bottom: 20px; padding: 20px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; align-items: center;">
            
            <!-- Shiny Selector from Database -->
            <div>
                <label for="shinyDatabaseSelect" style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-cyan-exp); display: block; margin-bottom: 6px;">
                    SELECIONE O SHINY (POKÉDEX):
                </label>
                <select id="shinyDatabaseSelect" class="saas-character-select" style="width: 100%; font-size: 13px;" onchange="onShinySelectChange()">
                    <option value="">-- Escolha um Shiny da Pokédex (422 Pokes) --</option>
                    <?php foreach ($allShinyTiersMap as $name => $tier): ?>
                        <option value="<?= htmlspecialchars($name) ?>" data-tier="<?= htmlspecialchars($tier) ?>">
                            <?= htmlspecialchars($name) ?> (<?= strtoupper($tier) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Tier Select -->
            <div>
                <label for="brokeTierSelect" style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-text-muted); display: block; margin-bottom: 6px;">
                    TIER DO SHINY:
                </label>
                <select id="brokeTierSelect" class="saas-character-select" style="width: 100%; font-size: 13px;" onchange="updateBrokeTracker()">
                    <option value="legendary">Legendary (Max: 22.535)</option>
                    <option value="ur">Ultra Rare (Max: 9.400)</option>
                    <option value="sr" selected>Super Rare (Max: 3.500)</option>
                    <option value="t1">Tier 1 (Max: 1.280)</option>
                    <option value="t2">Tier 2 (Max: ~900)</option>
                    <option value="t3">Tier 3 (Max: ~700)</option>
                    <option value="t4">Tier 4 (Max: ~600)</option>
                    <option value="t5">Tier 5 (Max: ~400)</option>
                    <option value="t6">Tier 6 (Max: ~200)</option>
                </select>
            </div>

            <!-- Current Brokes -->
            <div>
                <label for="currentBrokesInput" style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-cyan-exp); display: block; margin-bottom: 6px;">
                    QUANTIDADE DE BROKES (BOLAS JOGADAS):
                </label>
                <input type="number" id="currentBrokesInput" class="saas-character-select" value="28" min="0" max="50000" style="width: 100%; text-align: center; font-family: var(--font-pixel-numbers); font-size: 20px; color: var(--pk-cyan-exp); border-color: var(--pk-cyan-exp);" oninput="updateBrokeTracker()">
            </div>
        </div>
    </div>

    <!-- Brokes Status Banner & Progress Bar -->
    <div id="brokeStatusBanner" class="saas-card" style="margin-bottom: 20px; background: var(--pk-bg-card-inner); border: 2px solid var(--pk-cyan-exp); padding: 20px;">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
            <div>
                <div style="font-family: var(--font-pixel-heading); font-size: 11px; color: var(--pk-text-muted);">
                    PROGRESSO EM DIREÇÃO AO MAX BROKE (<span id="selectedShinyNameTitle" style="color: var(--pk-cyan-exp);">Shiny Rhydon - Tier 2</span>):
                </div>
                <div id="brokeCountDisplay" style="font-family: var(--font-pixel-numbers); font-size: 42px; font-weight: 700; color: var(--pk-cyan-exp); line-height: 1;">
                    28 <span style="font-size: 18px; color: var(--pk-text-muted);">/ 900 brokes</span>
                </div>
            </div>

            <div style="text-align: right;">
                <div id="brokePctBadge" class="saas-badge saas-badge-primary" style="font-size: 14px; padding: 6px 14px;">
                    3% DO MAX BROKE
                </div>
                <div id="remainingBrokesText" style="font-family: var(--font-pixel-body); font-size: 11px; color: var(--pk-yellow-gold); margin-top: 4px;">
                    Faltam 872 brokes para atingir a chance máxima
                </div>
            </div>
        </div>

        <!-- 2D Progress Bar -->
        <div class="metric-bar-outer" style="height: 14px; margin-top: 14px;">
            <div id="brokeProgressBar" class="metric-bar-fill profit" style="width: 3%;"></div>
        </div>
    </div>

    <!-- Rules & Community Observations Card -->
    <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-border-color); padding: 16px 20px;">
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px;">
            <svg width="18" height="18" fill="none" stroke="var(--pk-yellow-gold)" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h4 style="font-family: var(--font-pixel-heading); font-size: 11px; color: var(--pk-yellow-gold);">
                OBSERVAÇÕES OFICIAIS DE BROKES (BY MTS VITOR)
            </h4>
        </div>

        <ul style="list-style: none; display: flex; flex-direction: column; gap: 8px; font-size: 12px; color: var(--pk-text-body); font-family: var(--font-pixel-body);">
            <li style="display: flex; gap: 8px;">
                <span style="color: var(--pk-cyan-exp); font-weight: bold;">•</span>
                <div>
                    <strong>Premier / Alliance Balls:</strong> Premier e Alliance balls contam sempre para a contagem de brokes totais e sempre contam como a primeira bola jogada.
                </div>
            </li>
            <li style="display: flex; gap: 8px;">
                <span style="color: var(--pk-cyan-exp); font-weight: bold;">•</span>
                <div>
                    <strong>Apenas Shinies:</strong> A contagem de Max Broke se aplica exclusivamente a Pokémons Shinies (Pokémons normais não possuem limite máximo de brokes).
                </div>
            </li>
            <li style="display: flex; gap: 8px;">
                <span style="color: var(--pk-cyan-exp); font-weight: bold;">•</span>
                <div>
                    <strong>Chance Elevada:</strong> Atingir a quantidade máxima de brokes não garante 100% o catch, mas aumenta drasticamente a taxa de sucesso.
                </div>
            </li>
        </ul>
    </div>
</div>

<script>
const maxBrokesData = {
    'legendary': 22535,
    'ur': 9400,
    'sr': 3500,
    't1': 1280,
    't2': 900,
    't3': 700,
    't4': 600,
    't5': 400,
    't6': 200
};

function selectImportedShiny(shinyName, tier, kills) {
    const tierSelect = document.getElementById('brokeTierSelect');
    const input = document.getElementById('currentBrokesInput');
    const dbSelect = document.getElementById('shinyDatabaseSelect');
    const titleLabel = document.getElementById('selectedShinyNameTitle');

    if (tierSelect && tier) {
        tierSelect.value = tier.toLowerCase();
    }
    if (input) {
        input.value = kills;
    }
    if (dbSelect) {
        dbSelect.value = shinyName;
    }
    if (titleLabel) {
        titleLabel.innerText = `${shinyName} - ${tier.toUpperCase()}`;
    }

    updateBrokeTracker();
}

function onShinySelectChange() {
    const dbSelect = document.getElementById('shinyDatabaseSelect');
    const selectedOption = dbSelect.options[dbSelect.selectedIndex];
    const shinyName = dbSelect.value;
    const tier = selectedOption.getAttribute('data-tier');

    const tierSelect = document.getElementById('brokeTierSelect');
    const titleLabel = document.getElementById('selectedShinyNameTitle');

    if (tierSelect && tier) {
        tierSelect.value = tier.toLowerCase();
    }
    if (titleLabel && shinyName) {
        titleLabel.innerText = `${shinyName} - ${tier.toUpperCase()}`;
    }

    updateBrokeTracker();
}

function updateBrokeTracker() {
    const tier = document.getElementById('brokeTierSelect')?.value || 'sr';
    const currentBrokes = parseInt(document.getElementById('currentBrokesInput')?.value || '0', 10);
    const maxBroke = maxBrokesData[tier] || 3500;

    const pct = Math.min(100, Math.round((currentBrokes / maxBroke) * 100));

    const countDisplay = document.getElementById('brokeCountDisplay');
    const pctBadge = document.getElementById('brokePctBadge');
    const remainingText = document.getElementById('remainingBrokesText');
    const progressBar = document.getElementById('brokeProgressBar');
    const banner = document.getElementById('brokeStatusBanner');

    if (countDisplay) {
        countDisplay.innerHTML = `${currentBrokes.toLocaleString('pt-BR')} <span style="font-size: 18px; color: var(--pk-text-muted);">/ ${maxBroke.toLocaleString('pt-BR')} brokes</span>`;
    }

    if (progressBar) {
        progressBar.style.width = `${pct}%`;
    }

    if (currentBrokes >= maxBroke) {
        if (pctBadge) {
            pctBadge.className = 'saas-badge saas-badge-success';
            pctBadge.innerText = 'MAX BROKE ATINGIDO (CHANCE MÁXIMA)';
        }
        if (remainingText) {
            remainingText.style.color = 'var(--pk-green-hp)';
            remainingText.innerText = 'Limite máximo atingido! Chance de catch extremamente alta!';
        }
        if (banner) {
            banner.style.borderColor = 'var(--pk-green-hp)';
        }
    } else {
        const diff = maxBroke - currentBrokes;
        if (pctBadge) {
            pctBadge.className = 'saas-badge saas-badge-primary';
            pctBadge.innerText = `${pct}% DO MAX BROKE`;
        }
        if (remainingText) {
            remainingText.style.color = 'var(--pk-yellow-gold)';
            remainingText.innerText = `Faltam ${diff.toLocaleString('pt-BR')} brokes para atingir a chance máxima`;
        }
        if (banner) {
            banner.style.borderColor = 'var(--pk-cyan-exp)';
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // Auto select Shiny Rhydon from sample hunt if present
    selectImportedShiny('Shiny Rhydon', 't2', 28);
});
</script>
