// Pokémon Gen 5 UI Animations & Interactions
document.addEventListener('DOMContentLoaded', () => {
    // Animate stat bars filling up
    setTimeout(() => {
        const statBars = document.querySelectorAll('.stat-bar-fill');
        statBars.forEach(bar => {
            const targetFill = bar.getAttribute('data-fill') || '100%';
            bar.style.width = targetFill;
        });
    }, 150);

    console.log("C-Gear 5th Gen UI initialized.");
});
