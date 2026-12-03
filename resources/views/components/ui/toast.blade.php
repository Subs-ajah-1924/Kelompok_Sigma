<!-- Toast Container -->
<div 
    x-data="toastManager()" 
    @toast.window="addToast($event.detail)"
    class="fixed top-20 right-4 z-[200] flex flex-col gap-3 pointer-events-none"
    role="region"
    aria-live="polite"
    aria-label="Notifications">
    <template x-for="toast in toasts" :key="toast.id">
        <div 
            x-show="toast.visible"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="translate-x-full opacity-0"
            x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="translate-x-0 opacity-100"
            x-transition:leave-end="translate-x-full opacity-0"
            class="pointer-events-auto flex items-start gap-3 min-w-[320px] max-w-md px-4 py-3 rounded-xl shadow-lg backdrop-blur-sm border"
            :class="{
                'bg-tertiary-fixed/95 dark:bg-emerald-900/95 border-tertiary/30 dark:border-emerald-700 text-on-tertiary dark:text-emerald-100': toast.type === 'success',
                'bg-error-container/95 dark:bg-rose-900/95 border-error/30 dark:border-rose-700 text-on-error-container dark:text-rose-100': toast.type === 'error',
                'bg-surface-container-low/95 dark:bg-slate-800/95 border-outline-variant dark:border-slate-700 text-on-surface dark:text-slate-100': toast.type === 'info',
                'bg-amber-50/95 dark:bg-amber-900/95 border-amber-300 dark:border-amber-700 text-amber-900 dark:text-amber-100': toast.type === 'warning'
            }"
            role="alert">
            <div class="flex-shrink-0 mt-0.5">
                <x-ui.icon 
                    x-bind:name="toast.type === 'success' ? 'check_circle' : toast.type === 'error' ? 'error' : toast.type === 'warning' ? 'warning' : 'info'" 
                    size="20" />
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold" x-text="toast.message"></p>
            </div>
            <button 
                @click="removeToast(toast.id)" 
                class="flex-shrink-0 p-1 hover:bg-black/10 dark:hover:bg-white/10 rounded-lg transition-colors"
                aria-label="Close notification">
                <x-ui.icon name="close" size="16" />
            </button>
        </div>
    </template>
</div>

<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('toastManager', () => ({
        toasts: [],
        nextId: 1,
        
        addToast(detail) {
            const id = this.nextId++;
            const toast = {
                id,
                message: detail.message || 'Notification',
                type: detail.type || 'info',
                visible: true
            };
            
            this.toasts.push(toast);
            
            setTimeout(() => {
                this.removeToast(id);
            }, detail.duration || 4000);
        },
        
        removeToast(id) {
            const toast = this.toasts.find(t => t.id === id);
            if (toast) {
                toast.visible = false;
                setTimeout(() => {
                    this.toasts = this.toasts.filter(t => t.id !== id);
                }, 300);
            }
        }
    }));
});

// Helper function to dispatch toast
window.showToast = function(message, type = 'info', duration = 4000) {
    window.dispatchEvent(new CustomEvent('toast', {
        detail: { message, type, duration }
    }));
};

// Laravel flash to toast
document.addEventListener('DOMContentLoaded', () => {
    @if(session('success'))
        showToast('{{ session('success') }}', 'success');
    @endif
    
    @if(session('error'))
        showToast('{{ session('error') }}', 'error');
    @endif
    
    @if($errors->any())
        showToast('{{ $errors->first() }}', 'error');
    @endif
});
</script>
