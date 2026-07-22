<?php
/** @var string $activeTab */
$activeTab = $activeTab ?? 'dashboard';
?>
<!-- Clean 2D SaaS Sidebar Navigation with PkA Wiki Branding & Production-Ready Relative Links -->
<aside class="saas-sidebar">

    <!-- PkA Wiki Brand Header with Prominent Zekrom Pixel Art Icon -->
    <div class="saas-sidebar-brand"
        style="padding: 18px 20px; border-bottom: 1px solid var(--pk-border-color); display: flex; align-items: center; gap: 14px; margin-bottom: 16px;">
        <!-- Prominent Zekrom Pixel Art Image (60x60px) -->
        <img src="/HuntAnalyzer/public/assets/images/zekrom.png?v=4" alt="Zekrom Pixel Art" style="width: 60px; height: 60px; object-fit: contain; image-rendering: pixelated; filter: drop-shadow(0 0 10px rgba(56, 189, 248, 0.7)); flex-shrink: 0;">
        <div>
            <div style="font-family: var(--font-pixel-heading); font-size: 19px; font-weight: 700; color: var(--pk-yellow-gold); letter-spacing: 0.5px; line-height: 1.1;">
                PkA Wiki
            </div>
            <div style="font-family: var(--font-pixel-body); font-size: 10px; color: var(--pk-text-muted); margin-top: 4px;">
                Pokédex Hub
            </div>
        </div>
    </div>

    <ul class="saas-nav-list">
        <!-- 1. Dashboard (2D C-Gear / Pokédex Device) -->
        <li>
            <a href="?tab=dashboard"
                class="saas-nav-link <?= $activeTab === 'dashboard' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#38bdf8" stroke-width="2">
                    <rect x="5" y="3" width="14" height="18" rx="2" stroke="#38bdf8" />
                    <circle cx="9" cy="7" r="1.5" fill="#38bdf8" />
                    <line x1="13" y1="7" x2="16" y2="7" stroke="#38bdf8" />
                    <rect x="8" y="11" width="8" height="6" stroke="#38bdf8" />
                </svg>
                Dashboard
            </a>
        </li>

        <!-- 2. Planejador de Times (2D Battle Lightning Spark) -->
        <li>
            <a href="?tab=planner"
                class="saas-nav-link <?= $activeTab === 'planner' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fbbf24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" />
                </svg>
                Planejador de Times
            </a>
        </li>

        <!-- 3. Calculadora Star (2D 5-Star Badge) -->
        <li>
            <a href="?tab=costs"
                class="saas-nav-link <?= $activeTab === 'costs' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f43f5e" stroke-width="2">
                    <polygon points="12,2 15,8.5 22,9.5 17,14.5 18.5,21.5 12,18 5.5,21.5 7,14.5 2,9.5 9,8.5" />
                </svg>
                Calculadora Star
            </a>
        </li>

        <!-- 4. Brokes & Catch Rate (2D Pokéball Catch) -->
        <li>
            <a href="?tab=brokes"
                class="saas-nav-link <?= $activeTab === 'brokes' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#a855f7" stroke-width="2">
                    <circle cx="12" cy="12" r="9" stroke="#a855f7" />
                    <line x1="3" y1="12" x2="21" y2="12" stroke="#a855f7" />
                    <circle cx="12" cy="12" r="2.5" fill="#10192a" stroke="#a855f7" />
                </svg>
                Brokes & Catch Rate (Mts Vitor)
            </a>
        </li>

        <!-- 5. Localizações de Caça (2D Town Map Scroll) -->
        <li>
            <a href="?tab=locations"
                class="saas-nav-link <?= $activeTab === 'locations' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-6-3V4l6 3m0 13l6-3m-6 13V7m6 13l6-3V4l-6 3m0 13V7m0 0L9 4" />
                </svg>
                Localizações de Caça (Mts Vitor)
            </a>
        </li>

        <!-- 6. Dungeons (2D Dungeon Mountain Cave) -->
        <li>
            <a href="?tab=dungeons"
                class="saas-nav-link <?= $activeTab === 'dungeons' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#ec4899" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L13 4l-3 5-2-3-5 14z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 20a3 3 0 016 0" />
                </svg>
                Dungeons (Mts Vitor)
            </a>
        </li>

        <!-- 7. Tasks & Hazard Tasks (2D Trainer Item Bag) -->
        <li>
            <a href="?tab=tasks"
                class="saas-nav-link <?= $activeTab === 'tasks' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14v11a2 2 0 01-2 2H7a2 2 0 01-2-2V8z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 8V5a2 2 0 012-2h2a2 2 0 012 2v3" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6" />
                </svg>
                Tasks & Hazard Tasks (Mts Vitor)
            </a>
        </li>

        <!-- 8. Ginásios (2D Gym Badge Shield) -->
        <li>
            <a href="?tab=gyms" class="saas-nav-link <?= $activeTab === 'gyms' ? 'active' : '' ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#eab308" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 2L4 6v6c0 5.55 3.84 10.74 8 12 4.16-1.26 8-6.45 8-12V6l-8-4z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8m-4-4h8" />
                </svg>
                Ginásios (Mts Vitor)
            </a>
        </li>
    </ul>
</aside>