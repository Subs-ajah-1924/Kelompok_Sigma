import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('appLayout', () => ({
    mobile: {
        sidebarOpen: false
    },
    desktop: {
        sidebarExpanded: true
    },
    modals: {
        confirmLogout: false
    }
}));

Alpine.start();
