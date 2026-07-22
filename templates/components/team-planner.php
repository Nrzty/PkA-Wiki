<?php
/** @var array $teamEval */
?>
<!-- 2D C-Gear Team Planner & 550k Damage Meta Simulator -->
<div class="saas-card" id="teamPlannerModule">
    <div class="saas-card-header">
        <div class="saas-card-title">
            <svg width="18" height="18" fill="none" stroke="var(--pk-cyan-exp)" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            PLANEJADOR DE TIMES & SIMULADOR DE DANO (META 550K)
        </div>

        <!-- Mode Selector (Early Game: 3 Pokes vs End Game: 2 Pokes) -->
        <div style="display: flex; align-items: center; gap: 8px;">
            <span style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-text-muted);">MODO DE JOGO:</span>
            <select id="metaModeSelect" class="saas-character-select" onchange="recalculatePlanner()">
                <option value="early_game">Early Game (Meta: 550k com 3 Pokémons)</option>
                <option value="end_game">End Game (Meta: 550k com 2 Pokémons)</option>
            </select>
        </div>
    </div>

    <!-- 550k Target Status Banner -->
    <div id="metaStatusBanner" class="saas-card" style="margin-bottom: 20px; background: var(--pk-bg-card-inner); border: 2px solid var(--pk-green-hp);">
        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
            <div>
                <div style="font-family: var(--font-pixel-heading); font-size: 11px; color: var(--pk-text-muted);">
                    DANO TOTAL ESTIMADO DO TIME:
                </div>
                <div id="totalTeamDamageDisplay" style="font-family: var(--font-pixel-numbers); font-size: 42px; font-weight: 700; color: var(--pk-cyan-exp); line-height: 1;">
                    572.400 <span style="font-size: 18px;">dano</span>
                </div>
            </div>

            <!-- Target Goal Badge -->
            <div style="text-align: right;">
                <div id="metaGoalBadge" class="saas-badge saas-badge-success" style="font-size: 13px; padding: 6px 14px;">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    META BATIDA (550K+)
                </div>
                <div id="metaGapText" style="font-family: var(--font-pixel-body); font-size: 11px; color: var(--pk-green-hp); margin-top: 4px;">
                    +22.400 de dano acima da meta de 550.000
                </div>
            </div>
        </div>

        <!-- 550k Progress Bar -->
        <div class="metric-bar-outer" style="height: 12px; margin-top: 14px;">
            <div id="metaProgressBar" class="metric-bar-fill profit" style="width: 100%;"></div>
        </div>
    </div>

    <!-- Global Character Parameters Panel (Clean Numerical Inputs) -->
    <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-cyan-exp); margin-bottom: 20px; padding: 16px 20px;">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <svg width="16" height="16" fill="none" stroke="var(--pk-cyan-exp)" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                </svg>
                <span class="font-pixel-title" style="color: var(--pk-text-heading); font-size: 11px;">PARÂMETROS GLOBAIS DO PERSONAGEM</span>
            </div>
            <span id="totalBonusPctDisplay" class="saas-badge saas-badge-primary" style="font-size: 11px; padding: 4px 10px;">
                +43% BÔNUS TOTAL
            </span>
        </div>

        <!-- 4 Clean Input Columns -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; align-items: center;">
            <!-- Single Character Level Numerical Input -->
            <div>
                <label for="globalCharLevelInput" style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-cyan-exp); display: block; margin-bottom: 4px;">
                    NÍVEL PERSONAGEM:
                </label>
                <input type="number" id="globalCharLevelInput" class="saas-character-select" value="324" min="150" max="600" style="width: 100%; text-align: center; font-family: var(--font-pixel-numbers); font-size: 20px; color: var(--pk-cyan-exp); border-color: var(--pk-cyan-exp);" oninput="recalculatePlanner()">
            </div>

            <!-- Guild Bonus -->
            <div>
                <label for="bonusGuildInput" style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-text-muted); display: block; margin-bottom: 4px;">
                    BÔNUS GUILDA (%):
                </label>
                <input type="number" id="bonusGuildInput" class="saas-character-select" value="14" min="0" max="100" style="width: 100%; text-align: center; font-family: var(--font-pixel-numbers); font-size: 18px;" oninput="recalculatePlanner()">
            </div>

            <!-- Talent Bonus -->
            <div>
                <label for="bonusTalentInput" style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-text-muted); display: block; margin-bottom: 4px;">
                    BÔNUS TALENTOS (%):
                </label>
                <input type="number" id="bonusTalentInput" class="saas-character-select" value="13" min="0" max="100" style="width: 100%; text-align: center; font-family: var(--font-pixel-numbers); font-size: 18px;" oninput="recalculatePlanner()">
            </div>

            <!-- Item HELD Bonus -->
            <div>
                <label for="bonusItemHeldInput" style="font-family: var(--font-pixel-heading); font-size: 10px; color: var(--pk-text-muted); display: block; margin-bottom: 4px;">
                    BÔNUS HELD (%):
                </label>
                <input type="number" id="bonusItemHeldInput" class="saas-character-select" value="16" min="0" max="100" style="width: 100%; text-align: center; font-family: var(--font-pixel-numbers); font-size: 18px;" oninput="recalculatePlanner()">
            </div>
        </div>
    </div>

    <!-- Pokémon Team Slots (Slots 1, 2, 3) -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px; margin-bottom: 24px;">
        
        <!-- SLOT 1 -->
        <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-border-color);" id="slotContainer1">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span class="font-pixel-title" style="color: var(--pk-cyan-exp); font-size: 11px;">POKÉMON #1</span>
                <span id="slotDmgDisplay1" class="font-pixel-number" style="color: var(--pk-yellow-gold); font-size: 20px;">190.800 dano</span>
            </div>

            <div style="display: flex; flex-direction: column; gap: 10px;">
                <div>
                    <label style="font-size: 10px; font-family: var(--font-pixel-heading); color: var(--pk-text-muted); display: block; margin-bottom: 4px;">ROLE:</label>
                    <select id="roleSlot1" class="saas-character-select" style="width: 100%;" onchange="recalculatePlanner()">
                        <option value="dps_hardcc" selected>DPS HardCC</option>
                        <option value="dps_finalizador">DPS Finalizador</option>
                        <option value="off_tanker">Off Tanker</option>
                        <option value="tanker">Tanker</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; align-items: start;">
                    <div>
                        <label style="font-size: 10px; font-family: var(--font-pixel-heading); color: var(--pk-text-muted); display: block; margin-bottom: 4px;">TIER:</label>
                        <select id="tierSlot1" class="saas-character-select" style="width: 100%;" onchange="recalculatePlanner()">
                            <option value="t3">T3</option>
                            <option value="t2">T2</option>
                            <option value="t1">T1</option>
                            <option value="sr" selected>SR</option>
                            <option value="ur">UR</option>
                            <option value="legendary">Legendary</option>
                            <option value="mythic">Mythic</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 10px; font-family: var(--font-pixel-heading); color: var(--pk-text-muted); display: block; margin-bottom: 4px;">ESTRELAS:</label>
                        <select id="starsSlot1" class="saas-character-select" style="width: 100%;" onchange="recalculatePlanner()">
                            <option value="0">0★</option>
                            <option value="1">1★</option>
                            <option value="2">2★</option>
                            <option value="3" selected>3★</option>
                            <option value="4">4★</option>
                            <option value="5">5★ (MAX)</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 10px; font-family: var(--font-pixel-heading); color: var(--pk-text-muted); display: block; margin-bottom: 4px;">BOOST:</label>
                        <input type="number" id="boostSlot1" class="saas-character-select" value="0" min="0" max="100" style="width: 100%; text-align: center; font-family: var(--font-pixel-numbers); font-size: 14px;" oninput="recalculatePlanner()">
                    </div>
                </div>
            </div>
        </div>

        <!-- SLOT 2 -->
        <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-border-color);" id="slotContainer2">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span class="font-pixel-title" style="color: var(--pk-cyan-exp); font-size: 11px;">POKÉMON #2</span>
                <span id="slotDmgDisplay2" class="font-pixel-number" style="color: var(--pk-yellow-gold); font-size: 20px;">190.800 dano</span>
            </div>

            <div style="display: flex; flex-direction: column; gap: 10px;">
                <div>
                    <label style="font-size: 10px; font-family: var(--font-pixel-heading); color: var(--pk-text-muted); display: block; margin-bottom: 4px;">ROLE:</label>
                    <select id="roleSlot2" class="saas-character-select" style="width: 100%;" onchange="recalculatePlanner()">
                        <option value="dps_hardcc" selected>DPS HardCC</option>
                        <option value="dps_finalizador">DPS Finalizador</option>
                        <option value="off_tanker">Off Tanker</option>
                        <option value="tanker">Tanker</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; align-items: start;">
                    <div>
                        <label style="font-size: 10px; font-family: var(--font-pixel-heading); color: var(--pk-text-muted); display: block; margin-bottom: 4px;">TIER:</label>
                        <select id="tierSlot2" class="saas-character-select" style="width: 100%;" onchange="recalculatePlanner()">
                            <option value="t3">T3</option>
                            <option value="t2">T2</option>
                            <option value="t1">T1</option>
                            <option value="sr" selected>SR</option>
                            <option value="ur">UR</option>
                            <option value="legendary">Legendary</option>
                            <option value="mythic">Mythic</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 10px; font-family: var(--font-pixel-heading); color: var(--pk-text-muted); display: block; margin-bottom: 4px;">ESTRELAS:</label>
                        <select id="starsSlot2" class="saas-character-select" style="width: 100%;" onchange="recalculatePlanner()">
                            <option value="0">0★</option>
                            <option value="1">1★</option>
                            <option value="2">2★</option>
                            <option value="3" selected>3★</option>
                            <option value="4">4★</option>
                            <option value="5">5★ (MAX)</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 10px; font-family: var(--font-pixel-heading); color: var(--pk-text-muted); display: block; margin-bottom: 4px;">BOOST:</label>
                        <input type="number" id="boostSlot2" class="saas-character-select" value="0" min="0" max="100" style="width: 100%; text-align: center; font-family: var(--font-pixel-numbers); font-size: 14px;" oninput="recalculatePlanner()">
                    </div>
                </div>
            </div>
        </div>

        <!-- SLOT 3 (Visible in Early Game, Hidden in End Game) -->
        <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-border-color);" id="slotContainer3">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                <span class="font-pixel-title" style="color: var(--pk-cyan-exp); font-size: 11px;">POKÉMON #3</span>
                <span id="slotDmgDisplay3" class="font-pixel-number" style="color: var(--pk-yellow-gold); font-size: 20px;">190.800 dano</span>
            </div>

            <div style="display: flex; flex-direction: column; gap: 10px;">
                <div>
                    <label style="font-size: 10px; font-family: var(--font-pixel-heading); color: var(--pk-text-muted); display: block; margin-bottom: 4px;">ROLE:</label>
                    <select id="roleSlot3" class="saas-character-select" style="width: 100%;" onchange="recalculatePlanner()">
                        <option value="dps_hardcc" selected>DPS HardCC</option>
                        <option value="dps_finalizador">DPS Finalizador</option>
                        <option value="off_tanker">Off Tanker</option>
                        <option value="tanker">Tanker</option>
                    </select>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 8px; align-items: start;">
                    <div>
                        <label style="font-size: 10px; font-family: var(--font-pixel-heading); color: var(--pk-text-muted); display: block; margin-bottom: 4px;">TIER:</label>
                        <select id="tierSlot3" class="saas-character-select" style="width: 100%;" onchange="recalculatePlanner()">
                            <option value="t3">T3</option>
                            <option value="t2">T2</option>
                            <option value="t1">T1</option>
                            <option value="sr" selected>SR</option>
                            <option value="ur">UR</option>
                            <option value="legendary">Legendary</option>
                            <option value="mythic">Mythic</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 10px; font-family: var(--font-pixel-heading); color: var(--pk-text-muted); display: block; margin-bottom: 4px;">ESTRELAS:</label>
                        <select id="starsSlot3" class="saas-character-select" style="width: 100%;" onchange="recalculatePlanner()">
                            <option value="0">0★</option>
                            <option value="1">1★</option>
                            <option value="2">2★</option>
                            <option value="3" selected>3★</option>
                            <option value="4">4★</option>
                            <option value="5">5★ (MAX)</option>
                        </select>
                    </div>

                    <div>
                        <label style="font-size: 10px; font-family: var(--font-pixel-heading); color: var(--pk-text-muted); display: block; margin-bottom: 4px;">BOOST:</label>
                        <input type="number" id="boostSlot3" class="saas-character-select" value="0" min="0" max="100" style="width: 100%; text-align: center; font-family: var(--font-pixel-numbers); font-size: 14px;" oninput="recalculatePlanner()">
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- FAQ & CALCULATOR DISCLAIMER CARD -->
    <div class="saas-card" style="background: var(--pk-bg-card-inner); border: 1px solid var(--pk-border-color); padding: 16px 20px;">
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px;">
            <svg width="18" height="18" fill="none" stroke="var(--pk-yellow-gold)" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h4 style="font-family: var(--font-pixel-heading); font-size: 11px; color: var(--pk-yellow-gold);">
                FAQ & OBSERVAÇÕES IMPORTANTES DE CÁLCULO
            </h4>
        </div>

        <ul style="list-style: none; display: flex; flex-direction: column; gap: 8px; font-size: 12px; color: var(--pk-text-body); font-family: var(--font-pixel-body);">
            <li style="display: flex; gap: 8px;">
                <span style="color: var(--pk-cyan-exp); font-weight: bold;">•</span>
                <div>
                    <strong>Mecânica de Boost:</strong> Cada 1 nível de Boost aplicado ao Pokémon equivale a <strong>+3 Níveis efetivos no Personagem</strong> para fins de cálculo de dano.
                </div>
            </li>
            <li style="display: flex; gap: 8px;">
                <span style="color: var(--pk-cyan-exp); font-weight: bold;">•</span>
                <div>
                    <strong>Valores Aproximados:</strong> Os números e fórmulas exibidos neste simulador são aproximações baseadas nas métricas observadas e podem sofrer pequenos ajustes em patches/balanceamentos futuros do jogo.
                </div>
            </li>
            <li style="display: flex; gap: 8px;">
                <span style="color: var(--pk-cyan-exp); font-weight: bold;">•</span>
                <div>
                    <strong>Regra de Arredondamento para Baixo (Floor):</strong> Todos os cálculos de dano nesta ferramenta são estritamente <em>arredondados para baixo</em> para evitar sobrestimar o poder do seu time na busca pelos 550k.
                </div>
            </li>
        </ul>
    </div>
</div>