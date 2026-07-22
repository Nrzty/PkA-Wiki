<?php
include __DIR__ . '/../layout/header.php';

if (($activeTab ?? 'dashboard') === 'planner'): ?>

    <!-- Planejador de Times (Simulador Meta 550k) -->
    <?php include __DIR__ . '/../components/team-planner.php'; ?>

<?php elseif (($activeTab ?? 'dashboard') === 'costs'): ?>

    <!-- Calculadora Star & Conversor de Gold (By Mts Vitor) -->
    <?php include __DIR__ . '/../components/evolution-costs.php'; ?>

<?php elseif (($activeTab ?? 'dashboard') === 'brokes'): ?>

    <!-- Rastreador de Brokes & Catch Rate Integrado com JSON (By Mts Vitor) -->
    <?php include __DIR__ . '/../components/brokes-tracker.php'; ?>

<?php elseif (($activeTab ?? 'dashboard') === 'locations'): ?>

    <!-- Guia Exclusivo de Localizações de Caça por Pokémon (By Mts Vitor) -->
    <?php include __DIR__ . '/../components/locations-guide.php'; ?>

<?php elseif (($activeTab ?? 'dashboard') === 'dungeons'): ?>

    <!-- Guia Exclusivo de Dungeons (By Mts Vitor) -->
    <?php include __DIR__ . '/../components/dungeons-guide.php'; ?>

<?php elseif (($activeTab ?? 'dashboard') === 'tasks'): ?>

    <!-- Guia Exclusivo de Hazard Tasks e NPCs (By Mts Vitor) -->
    <?php include __DIR__ . '/../components/tasks-guide.php'; ?>

<?php elseif (($activeTab ?? 'dashboard') === 'gyms'): ?>

    <!-- Guia Exclusivo de Ginásios Lvl 250+ (By Mts Vitor) -->
    <?php include __DIR__ . '/../components/gyms-guide.php'; ?>

<?php else: ?>

    <!-- SaaS Metrics Cards (4 Top Kpis) -->
    <?php include __DIR__ . '/../components/saas-metrics.php'; ?>

    <!-- Data Tables Grid (Creatures & Loot Details) -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 24px;">
        <!-- Creatures Killed Table -->
        <?php include __DIR__ . '/../components/creatures-table.php'; ?>

        <!-- Loot Detailed Table -->
        <?php include __DIR__ . '/../components/loot-table.php'; ?>
    </div>

<?php endif;

include __DIR__ . '/../layout/footer.php';
?>
