// Real-time 550k Pokémon Team Damage Simulator JS & Star/Boost Cost Calculator
// Data & Formulas Credited to: PokéAlliance Public Pokédex (By Mts Vitor)

const baseDmgTable = {
    'dps_finalizador': { 't3': 40000, 't2': 50000, 't1': 60000, 'sr': 70000, 'ur': 82000, 'legendary': 95000, 'mythic': 110000 },
    'dps_hardcc': { 't3': 35000, 't2': 45000, 't1': 54000, 'sr': 60000, 'ur': 70000, 'legendary': 80000, 'mythic': 95000 },
    'off_tanker': { 't3': 30000, 't2': 40000, 't1': 50000, 'sr': 55000, 'ur': 65000, 'legendary': 75000, 'mythic': 90000 },
    'tanker': { 't3': 30000, 't2': 30000, 't1': 32000, 'sr': 32000, 'ur': 34000, 'legendary': 38000, 'mythic': 45000 }
};

const starBonuses = {
    't3': 0.02, 't2': 0.04, 't1': 0.06, 'sr': 0.08, 'ur': 0.10, 'legendary': 0.15, 'mythic': 0.20
};

// Star Ascension Costs per level (DD, KK) - By Mts Vitor
const starCostsTable = {
    't3': { 1: [4, 1.0], 2: [8, 2.0], 3: [12, 3.0], 4: [16, 4.0], 5: [20, 5.0] },
    't2': { 1: [6, 1.5], 2: [12, 3.0], 3: [18, 4.5], 4: [24, 6.0], 5: [30, 7.5] },
    't1': { 1: [12, 3.0], 2: [24, 6.0], 3: [36, 9.0], 4: [48, 12.0], 5: [60, 15.0] },
    'sr': { 1: [18, 4.5], 2: [36, 9.0], 3: [54, 13.5], 4: [72, 18.0], 5: [90, 22.5] },
    'ur': { 1: [24, 6.0], 2: [48, 12.0], 3: [72, 18.0], 4: [96, 24.0], 5: [120, 30.0] },
    'legendary': { 1: [36, 9.0], 2: [72, 18.0], 3: [108, 27.0], 4: [144, 36.0], 5: [180, 45.0] },
    'mythic': { 1: [50, 12.5], 2: [100, 25.0], 3: [150, 37.5], 4: [200, 50.0], 5: [250, 62.5] }
};

function calculateDmg(role, tier, characterLevel, boost, stars, guildPct, talentPct, itemHeldPct) {
    const base = (baseDmgTable[role] && baseDmgTable[role][tier]) ? baseDmgTable[role][tier] : 35000;
    const starBonus = starBonuses[tier] || 0.05;

    // Effective Level = Character Level + (Boost * 3)
    const effectiveLevel = characterLevel + (boost * 3);

    const starMult = 1.0 + (stars * starBonus);
    const levelMult = 1.0 + Math.max(0, (effectiveLevel - 150) * 0.00264);
    const bonusMult = 1.0 + (guildPct + talentPct + itemHeldPct);

    // Always round down (Math.floor)
    return Math.floor(base * starMult * levelMult * bonusMult);
}

function calculateStarCost(tier, targetStars) {
    const costs = starCostsTable[tier] || starCostsTable['sr'];
    let totalDD = 0;
    let totalKK = 0;

    for (let s = 1; s <= Math.min(5, targetStars); s++) {
        if (costs[s]) {
            totalDD += costs[s][0];
            totalKK += costs[s][1];
        }
    }

    return { dd: totalDD, kk: totalKK };
}

function formatNum(n) {
    return n.toLocaleString('pt-BR');
}

function recalculatePlanner() {
    const metaMode = document.getElementById('metaModeSelect')?.value || 'early_game';
    const isEndGame = metaMode === 'end_game';

    // Single Global Character Level
    const globalCharLevel = parseInt(document.getElementById('globalCharLevelInput')?.value || '324', 10);

    // Global Character Bonus Inputs
    const guildPctInput = parseFloat(document.getElementById('bonusGuildInput')?.value || '14') / 100;
    const talentPctInput = parseFloat(document.getElementById('bonusTalentInput')?.value || '13') / 100;
    const itemHeldPctInput = parseFloat(document.getElementById('bonusItemHeldInput')?.value || '16') / 100;

    // Display total bonus multiplier percentage
    const totalBonusPct = Math.round((guildPctInput + talentPctInput + itemHeldPctInput) * 100);
    const totalBonusDisplay = document.getElementById('totalBonusPctDisplay');
    if (totalBonusDisplay) {
        totalBonusDisplay.innerText = `+${totalBonusPct}% BÔNUS TOTAL`;
    }

    // Toggle Slot 3 Visibility
    const slot3Container = document.getElementById('slotContainer3');
    if (slot3Container) {
        slot3Container.style.display = isEndGame ? 'none' : 'block';
    }

    const activeCount = isEndGame ? 2 : 3;
    let totalDmg = 0;
    let totalTeamDD = 0;
    let totalTeamKK = 0;

    for (let i = 1; i <= activeCount; i++) {
        const role = document.getElementById(`roleSlot${i}`)?.value || 'dps_hardcc';
        const tier = document.getElementById(`tierSlot${i}`)?.value || 'sr';
        const boost = parseInt(document.getElementById(`boostSlot${i}`)?.value || '0', 10);
        const stars = parseInt(document.getElementById(`starsSlot${i}`)?.value || '3', 10);

        const dmg = calculateDmg(role, tier, globalCharLevel, boost, stars, guildPctInput, talentPctInput, itemHeldPctInput);
        totalDmg += dmg;

        const starCost = calculateStarCost(tier, stars);
        totalTeamDD += starCost.dd;
        totalTeamKK += starCost.kk;

        const slotDmgLabel = document.getElementById(`slotDmgDisplay${i}`);
        if (slotDmgLabel) slotDmgLabel.innerText = `${formatNum(dmg)} dano`;

        const slotCostLabel = document.getElementById(`slotStarCostDisplay${i}`);
        if (slotCostLabel) {
            slotCostLabel.innerText = stars > 0 ? `Custo Estrelas: ${starCost.dd} DD | ${starCost.kk.toFixed(1)} KK` : `Sem custo (0 Estrelas)`;
        }
    }

    // Total Team Star Costs Display
    const teamCostDisplay = document.getElementById('totalTeamStarCostDisplay');
    if (teamCostDisplay) {
        teamCostDisplay.innerText = `CUSTO TOTAL DE ESTRELAS DO TIME: ${totalTeamDD} DD | ${totalTeamKK.toFixed(1)} KK`;
    }

    // Target Check (550,000 Dano Target Meta)
    const targetMeta = 550000;
    const totalDisplay = document.getElementById('totalTeamDamageDisplay');
    const goalBadge = document.getElementById('metaGoalBadge');
    const gapText = document.getElementById('metaGapText');
    const progressBar = document.getElementById('metaProgressBar');
    const banner = document.getElementById('metaStatusBanner');

    if (totalDisplay) {
        totalDisplay.innerText = `${formatNum(totalDmg)} dano`;
    }

    const pct = Math.min(100, Math.round((totalDmg / targetMeta) * 100));
    if (progressBar) {
        progressBar.style.width = `${pct}%`;
    }

    const checkIcon = `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>`;
    const crossIcon = `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>`;

    if (totalDmg >= targetMeta) {
        const diff = totalDmg - targetMeta;
        if (goalBadge) {
            goalBadge.className = 'saas-badge saas-badge-success';
            goalBadge.style.fontSize = '13px';
            goalBadge.style.padding = '6px 14px';
            goalBadge.innerHTML = `${checkIcon} META BATIDA (${isEndGame ? '2 POKÉMONS' : '3 POKÉMONS'})`;
        }
        if (gapText) {
            gapText.style.color = 'var(--pk-green-hp)';
            gapText.innerText = `+${formatNum(diff)} de dano acima da meta de 550.000`;
        }
        if (banner) {
            banner.style.borderColor = 'var(--pk-green-hp)';
        }
        if (progressBar) {
            progressBar.className = 'metric-bar-fill profit';
        }
    } else {
        const diff = targetMeta - totalDmg;
        if (goalBadge) {
            goalBadge.className = 'saas-badge saas-badge-danger';
            goalBadge.style.fontSize = '13px';
            goalBadge.style.padding = '6px 14px';
            goalBadge.innerHTML = `${crossIcon} ABAIXO DA META (${isEndGame ? '2 POKÉMONS' : '3 POKÉMONS'})`;
        }
        if (gapText) {
            gapText.style.color = 'var(--pk-red-waste)';
            gapText.innerText = `Faltam -${formatNum(diff)} de dano para fechar a meta de 550.000`;
        }
        if (banner) {
            banner.style.borderColor = 'var(--pk-red-waste)';
        }
        if (progressBar) {
            progressBar.className = 'metric-bar-fill waste';
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    recalculatePlanner();
});
