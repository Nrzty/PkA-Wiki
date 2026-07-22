<?php
/** @var string $selectedCharacterSlug */
/** @var int $selectedPeriodDays */
/** @var array $allCharacters */
/** @var \HuntAnalyzer\Support\Security $security */
?>
<!-- SaaS Top Header Bar with Multi-Character & Period Filter -->
<header class="saas-topbar">
    <div style="display: flex; align-items: center; gap: 16px; flex-wrap: wrap;">
        <!-- Character Selector with Obfuscated Session Tokens -->
        <div style="display: flex; align-items: center; gap: 8px;">
            <svg width="18" height="18" fill="none" stroke="var(--pk-cyan-exp)" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <label for="charSelect" style="font-family: var(--font-pixel-heading); font-size: 11px; color: var(--pk-text-muted);">PERSONAGEM:</label>
            <select id="charSelect" class="saas-character-select" onchange="updateFilters()">
                <option value="<?= $security->encodeToken('all') ?>" <?= $selectedCharacterSlug === 'all' ? 'selected' : '' ?>>
                    [Todos os Personagens]
                </option>
                <?php if (!empty($allCharacters)): ?>
                    <?php foreach ($allCharacters as $char): 
                        $token = $security->encodeToken($char->slug);
                    ?>
                        <option value="<?= htmlspecialchars($token) ?>" <?= $selectedCharacterSlug === $char->slug ? 'selected' : '' ?>>
                            <?= htmlspecialchars($char->name) ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <!-- Period Filter (7, 30, 60 days, All time) -->
        <div style="display: flex; align-items: center; gap: 8px;">
            <svg width="18" height="18" fill="none" stroke="var(--pk-yellow-gold)" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <label for="periodSelect" style="font-family: var(--font-pixel-heading); font-size: 11px; color: var(--pk-text-muted);">PERÍODO:</label>
            <select id="periodSelect" class="saas-character-select" onchange="updateFilters()">
                <option value="0" <?= $selectedPeriodDays === 0 ? 'selected' : '' ?>>Todas as Hunts (Geral)</option>
                <option value="7" <?= $selectedPeriodDays === 7 ? 'selected' : '' ?>>Últimos 7 dias</option>
                <option value="30" <?= $selectedPeriodDays === 30 ? 'selected' : '' ?>>Últimos 30 dias</option>
                <option value="60" <?= $selectedPeriodDays === 60 ? 'selected' : '' ?>>Últimos 60 dias</option>
            </select>
        </div>
    </div>

    <div style="display: flex; align-items: center; gap: 12px;">
        <button id="btnOpenImportModal" class="saas-btn saas-btn-primary">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Importar Nova Hunt
        </button>
    </div>
</header>

<script>
function updateFilters() {
    const charToken = document.getElementById('charSelect').value;
    const periodDays = document.getElementById('periodSelect').value;
    window.location.href = `/HuntAnalyzer/public/?c=${encodeURIComponent(charToken)}&p=${encodeURIComponent(periodDays)}`;
}
</script>
