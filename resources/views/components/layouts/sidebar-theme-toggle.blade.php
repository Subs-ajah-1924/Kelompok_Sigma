<div class="flex items-center justify-between p-1 rounded-xl bg-surface-container-highest/10 dark:bg-slate-800/60">
    <button 
        type="button" 
        onclick="setTheme('light')" 
        class="theme-btn-light flex-1 flex items-center justify-center gap-1.5 py-1.5 rounded-lg font-label-sm text-label-sm font-semibold transition-colors bg-surface-container-lowest text-on-surface shadow-xs dark:bg-transparent dark:text-outline-variant dark:shadow-none"
        aria-label="Light mode">
        <x-ui.icon name="light_mode" size="16" />
        <span>Light</span>
    </button>
    <button 
        type="button" 
        onclick="setTheme('dark')" 
        class="theme-btn-dark flex-1 flex items-center justify-center gap-1.5 py-1.5 rounded-lg font-label-sm text-label-sm font-semibold transition-colors text-outline-variant dark:bg-surface-container-lowest dark:text-on-surface dark:shadow-xs"
        aria-label="Dark mode">
        <x-ui.icon name="dark_mode" size="16" />
        <span>Dark</span>
    </button>
</div>
