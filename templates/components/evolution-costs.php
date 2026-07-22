<!-- 2D C-Gear Star Ascension Cost & Gold Converter (By Mts Vitor) -->
<div class="saas-card" id="evolutionCostsModule">
    <div class="saas-card-header">
        <div class="saas-card-title">
            <svg width="18" height="18" fill="none" stroke="var(--pk-yellow-gold)" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            CALCULADORA STAR & CONVERSOR DE GOLD
        </div>
        <span class="saas-badge saas-badge-primary" style="font-size: 9px;">
            CRÉDITOS: POKÉDEX PÚBLICA POKEALLIANCE (BY MTS VITOR)
        </span>
    </div>

    <!-- Selection & Price Inputs Grid -->
    <div class="saas-card"
        style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-cyan-exp); margin-bottom: 24px; padding: 20px;">
        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; align-items: start;">
            <div>
                <label for="costTierSelect"
                    style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-text-muted); display: block; margin-bottom: 6px;">
                    TIER DO POKÉMON:
                </label>
                <select id="costTierSelect" class="saas-character-select" style="width: 100%; font-size: 14px;"
                    onchange="updateEvolutionCost()">
                    <option value="t3">Tier 3 (T3)</option>
                    <option value="t2">Tier 2 (T2)</option>
                    <option value="t1">Tier 1 (T1)</option>
                    <option value="sr" selected>Super Rare (SR)</option>
                    <option value="ur">Ultra Rare (UR)</option>
                    <option value="legendary">Legendary</option>
                    <option value="mythic">Mythic</option>
                </select>
            </div>

            <div>
                <label for="costStarSelect"
                    style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-text-muted); display: block; margin-bottom: 6px;">
                    ESTRELA OBJETIVO:
                </label>
                <select id="costStarSelect" class="saas-character-select" style="width: 100%; font-size: 14px;"
                    onchange="updateEvolutionCost()">
                    <option value="1">1ª Estrela (0 -> 1★)</option>
                    <option value="2">2ª Estrela (1 -> 2★)</option>
                    <option value="3" selected>3ª Estrela (2 -> 3★)</option>
                    <option value="4">4ª Estrela (3 -> 4★)</option>
                    <option value="5">5ª Estrela (4 -> 5★)</option>
                    <option value="all">Total Acumulado (0 -> 5★ MAX)</option>
                </select>
            </div>

            <!-- Smart Flexible Price of 1 Diamond (DD) in Gold or KK -->
            <div>
                <label for="ddPriceInput"
                    style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-cyan-exp); display: block; margin-bottom: 6px;">
                    VALOR DE 1 DD:
                </label>
                <input type="text" id="ddPriceInput" class="saas-character-select" value="3800000"
                    style="width: 100%; text-align: center; font-family: var(--font-pixel-numbers); font-size: 18px; color: var(--pk-cyan-exp); border-color: var(--pk-cyan-exp);"
                    oninput="updateEvolutionCost()">
                <div id="ddPriceFormatDisplay"
                    style="font-family: var(--font-pixel-body); font-size: 10px; color: var(--pk-cyan-exp); margin-top: 4px; text-align: center;">
                    = 3.800.000 Gold (3,80 KK)
                </div>
            </div>
        </div>
    </div>

    <!-- Calculated Cost Result Display Grid -->
    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">

        <!-- Total Diamond Dollars Required -->
        <div class="saas-card"
            style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-border-color); padding: 18px; text-align: center;">
            <div
                style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-cyan-exp); margin-bottom: 4px;">
                DIAMOND DOLLARS (DD)
            </div>
            <div id="costDDDisplay" class="font-pixel-number"
                style="font-size: 38px; font-weight: 700; color: var(--pk-cyan-exp); line-height: 1;">
                54 <span style="font-size: 16px;">DD</span>
            </div>
        </div>

        <!-- Fixed Gold Cost in KK -->
        <div class="saas-card"
            style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-border-color); padding: 18px; text-align: center;">
            <div
                style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-text-muted); margin-bottom: 4px;">
                CUSTO DIRETO EM GOLD (KK)
            </div>
            <div id="costKKDisplay" class="font-pixel-number"
                style="font-size: 38px; font-weight: 700; color: var(--pk-text-heading); line-height: 1;">
                13,50 <span style="font-size: 16px;">KK</span>
            </div>
            <div id="costKKRawDisplay"
                style="font-family: var(--font-pixel-body); font-size: 10px; color: var(--pk-text-muted); margin-top: 4px;">
                13.500.000 Gold
            </div>
        </div>

        <!-- TOTAL CONVERTED GOLD COST (KK) -->
        <div class="saas-card"
            style="background: var(--pk-bg-card-inner); border: 2px solid var(--pk-yellow-gold); padding: 18px; text-align: center;">
            <div
                style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-yellow-gold); margin-bottom: 4px;">
                CUSTO TOTAL FINAL EM GOLD (KK)
            </div>
            <div id="costTotalGoldKKDisplay" class="font-pixel-number"
                style="font-size: 38px; font-weight: 700; color: var(--pk-yellow-gold); line-height: 1;">
                218,70 <span style="font-size: 16px;">KK</span>
            </div>
            <div id="costTotalGoldRawDisplay"
                style="font-family: var(--font-pixel-body); font-size: 10px; color: var(--pk-green-hp); margin-top: 4px;">
                = 218.700.000 Gold (Total)
            </div>
        </div>
    </div>
</div>

<script>
    const starCostsData = {
        't3': { 1: [4, 1.0], 2: [8, 2.0], 3: [12, 3.0], 4: [16, 4.0], 5: [20, 5.0] },
        't2': { 1: [6, 1.5], 2: [12, 3.0], 3: [18, 4.5], 4: [24, 6.0], 5: [30, 7.5] },
        't1': { 1: [12, 3.0], 2: [24, 6.0], 3: [36, 9.0], 4: [48, 12.0], 5: [60, 15.0] },
        'sr': { 1: [18, 4.5], 2: [36, 9.0], 3: [54, 13.5], 4: [72, 18.0], 5: [90, 22.5] },
        'ur': { 1: [24, 6.0], 2: [48, 12.0], 3: [72, 18.0], 4: [96, 24.0], 5: [120, 30.0] },
        'legendary': { 1: [36, 9.0], 2: [72, 18.0], 3: [108, 27.0], 4: [144, 36.0], 5: [180, 45.0] },
        'mythic': { 1: [50, 12.5], 2: [100, 25.0], 3: [150, 37.5], 4: [200, 50.0], 5: [250, 62.5] }
    };

    function formatGoldKK(val) {
        return val.toLocaleString('pt-BR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function updateEvolutionCost() {
        const tier = document.getElementById('costTierSelect')?.value || 'sr';
        const starOption = document.getElementById('costStarSelect')?.value || '3';

        let rawInputStr = (document.getElementById('ddPriceInput')?.value || '3800000').replace(/\./g, '').replace(',', '.');
        let parsedInputVal = parseFloat(rawInputStr) || 0;

        // Smart detection: if user types 3800000 (Gold), convert to KK by dividing by 1.000.000
        let ddPriceInKK = parsedInputVal >= 1000 ? (parsedInputVal / 1000000) : parsedInputVal;
        let ddPriceInGold = Math.round(ddPriceInKK * 1000000);

        const priceDisplay = document.getElementById('ddPriceFormatDisplay');
        if (priceDisplay) {
            priceDisplay.innerText = `= ${ddPriceInGold.toLocaleString('pt-BR')} Gold (${formatGoldKK(ddPriceInKK)} KK)`;
        }

        let totalDD = 0;
        let baseKK = 0;

        const costs = starCostsData[tier] || starCostsData['sr'];

        if (starOption === 'all') {
            for (let s = 1; s <= 5; s++) {
                totalDD += costs[s][0];
                baseKK += costs[s][1];
            }
        } else {
            const s = parseInt(starOption, 10);
            if (costs[s]) {
                totalDD = costs[s][0];
                baseKK = costs[s][1];
            }
        }

        const totalConvertedGoldKK = (totalDD * ddPriceInKK) + baseKK;
        const totalConvertedGoldRaw = Math.round(totalConvertedGoldKK * 1000000);

        const ddLabel = document.getElementById('costDDDisplay');
        const kkLabel = document.getElementById('costKKDisplay');
        const kkRawLabel = document.getElementById('costKKRawDisplay');
        const totalGoldLabel = document.getElementById('costTotalGoldKKDisplay');
        const totalGoldRawLabel = document.getElementById('costTotalGoldRawDisplay');

        if (ddLabel) ddLabel.innerHTML = `${totalDD.toLocaleString('pt-BR')} <span style="font-size: 16px;">DD</span>`;
        if (kkLabel) kkLabel.innerHTML = `${formatGoldKK(baseKK)} <span style="font-size: 16px;">KK</span>`;
        if (kkRawLabel) kkRawLabel.innerText = `${Math.round(baseKK * 1000000).toLocaleString('pt-BR')} Gold`;
        if (totalGoldLabel) totalGoldLabel.innerHTML = `${formatGoldKK(totalConvertedGoldKK)} <span style="font-size: 16px;">KK</span>`;
        if (totalGoldRawLabel) totalGoldRawLabel.innerText = `= ${totalConvertedGoldRaw.toLocaleString('pt-BR')} Gold (Total)`;
    }

    document.addEventListener('DOMContentLoaded', updateEvolutionCost);
</script>