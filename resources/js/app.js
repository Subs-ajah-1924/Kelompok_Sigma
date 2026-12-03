import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('appLayout', () => ({
    mobile: {
        sidebarOpen: false,
        touchStartX: 0,
        touchEndX: 0,
        
        handleTouchStart(e) {
            this.touchStartX = e.changedTouches[0].screenX;
        },
        
        handleTouchEnd(e) {
            this.touchEndX = e.changedTouches[0].screenX;
            this.handleSwipe();
        },
        
        handleSwipe() {
            const swipeThreshold = 50;
            const swipeDiff = this.touchEndX - this.touchStartX;
            
            // Swipe right (open sidebar)
            if (swipeDiff > swipeThreshold && this.touchStartX < 50) {
                this.sidebarOpen = true;
            }
            
            // Swipe left (close sidebar)
            if (swipeDiff < -swipeThreshold && this.sidebarOpen) {
                this.sidebarOpen = false;
            }
        }
    },
    desktop: {
        sidebarExpanded: true
    },
    modals: {
        confirmLogout: false
    }
}));

Alpine.start();
