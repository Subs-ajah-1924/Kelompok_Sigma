import Alpine from 'alpinejs';

window.Alpine = Alpine;

window.togglePassword = (inputId, iconId) => {
    const passwordInput = document.getElementById(inputId);
    const eyeIcon = document.getElementById(iconId);
    const toggleButton = eyeIcon?.closest('button');

    if (!passwordInput || !eyeIcon || !toggleButton) {
        return;
    }

    const isVisible = passwordInput.type === 'password';

    passwordInput.type = isVisible ? 'text' : 'password';
    eyeIcon.textContent = isVisible ? 'visibility_off' : 'visibility';
    toggleButton.setAttribute('aria-label', isVisible ? 'Sembunyikan password' : 'Tampilkan password');
    toggleButton.setAttribute('aria-pressed', String(isVisible));
};

document.addEventListener('click', event => {
    const toggleButton = event.target.closest('[data-password-toggle]');

    if (!toggleButton) {
        return;
    }

    event.preventDefault();
    window.togglePassword(
        toggleButton.dataset.passwordToggle,
        toggleButton.dataset.passwordIcon,
    );
});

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

Alpine.data('deadlinePicker', (initialValue = '') => {
    const pad = n => String(n).padStart(2, '0');
    const months = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    const shortMonths = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const shortDays = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

    const now = new Date();
    const todayYear = now.getFullYear();
    const todayMonth = now.getMonth();
    const todayDay = now.getDate();

    const defaultDate = new Date(todayYear, todayMonth, todayDay + 1);
    let selectedYear = defaultDate.getFullYear();
    let selectedMonth = defaultDate.getMonth();
    let selectedDay = defaultDate.getDate();
    let hour = 23;
    let minute = 59;

    const match = typeof initialValue === 'string'
        ? initialValue.trim().match(/^(\d{4})-(\d{2})-(\d{2})[T ](\d{2}):(\d{2})/)
        : null;

    if (match) {
        selectedYear = Number(match[1]);
        selectedMonth = Math.max(0, Math.min(11, Number(match[2]) - 1));
        selectedDay = Math.max(1, Math.min(31, Number(match[3])));
        hour = Math.max(0, Math.min(23, Number(match[4])));
        minute = Math.max(0, Math.min(59, Number(match[5])));
    }

    const toOrdinal = (y, m, d) => Date.UTC(y, m, d);

    return {
        months,
        weekdays: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
        hours: Array.from({ length: 24 }, (_, i) => i),
        minutes: Array.from({ length: 60 }, (_, i) => i),
        timePresets: [
            { label: '08:00', hour: 8, minute: 0 },
            { label: '12:00', hour: 12, minute: 0 },
            { label: '17:00', hour: 17, minute: 0 },
            { label: '23:59', hour: 23, minute: 59 },
        ],
        todayYear,
        todayMonth,
        todayDay,
        viewYear: selectedYear,
        viewMonth: selectedMonth,
        selectedYear,
        selectedMonth,
        selectedDay,
        hour,
        minute,

        get years() {
            const minYear = Math.min(this.todayYear - 1, this.selectedYear, this.viewYear);
            const maxYear = Math.max(this.todayYear + 5, this.selectedYear + 1, this.viewYear + 1);
            return Array.from({ length: maxYear - minYear + 1 }, (_, i) => minYear + i);
        },

        get formattedValue() {
            return `${this.selectedYear}-${pad(this.selectedMonth + 1)}-${pad(this.selectedDay)}T${pad(this.hour)}:${pad(this.minute)}`;
        },

        get humanReadable() {
            const dateObj = new Date(this.selectedYear, this.selectedMonth, this.selectedDay);
            const dayName = shortDays[dateObj.getDay()];
            return `${dayName}, ${this.selectedDay} ${shortMonths[this.selectedMonth]} ${this.selectedYear} · ${pad(this.hour)}:${pad(this.minute)}`;
        },

        get relativeHint() {
            const diffDays = Math.round(
                (toOrdinal(this.selectedYear, this.selectedMonth, this.selectedDay) - toOrdinal(this.todayYear, this.todayMonth, this.todayDay)) / 86400000
            );
            if (diffDays < 0) return `${Math.abs(diffDays)} hari yang lalu`;
            if (diffDays === 0) return 'Hari ini';
            if (diffDays === 1) return 'Besok';
            return `${diffDays} hari dari sekarang`;
        },

        get calendarCells() {
            const firstOfMonth = new Date(this.viewYear, this.viewMonth, 1);
            const mondayOffset = (firstOfMonth.getDay() + 6) % 7;
            const start = new Date(this.viewYear, this.viewMonth, 1 - mondayOffset);

            const todayOrd = toOrdinal(this.todayYear, this.todayMonth, this.todayDay);
            const selectedOrd = toOrdinal(this.selectedYear, this.selectedMonth, this.selectedDay);
            const hasForwardSpan = selectedOrd > todayOrd;

            const cells = [];
            for (let i = 0; i < 42; i++) {
                const d = new Date(start.getFullYear(), start.getMonth(), start.getDate() + i);
                const y = d.getFullYear();
                const m = d.getMonth();
                const day = d.getDate();
                const ord = toOrdinal(y, m, day);

                const isSelected = ord === selectedOrd;
                const isToday = ord === todayOrd;
                const isInRange = hasForwardSpan && ord >= todayOrd && ord <= selectedOrd;

                cells.push({
                    key: `${y}-${pad(m + 1)}-${pad(day)}`,
                    year: y,
                    month: m,
                    day,
                    inCurrentMonth: y === this.viewYear && m === this.viewMonth,
                    isSelected,
                    isToday,
                    isInRange,
                    isRangeStart: hasForwardSpan && isToday,
                    isRangeEnd: hasForwardSpan && isSelected,
                    isRowStart: i % 7 === 0,
                    isRowEnd: i % 7 === 6,
                    ariaLabel: `${day} ${months[m]} ${y}`,
                });
            }

            return cells;
        },

        pad(value) {
            return pad(value);
        },

        prevMonth() {
            if (this.viewMonth === 0) {
                this.viewMonth = 11;
                this.viewYear -= 1;
            } else {
                this.viewMonth -= 1;
            }
        },

        nextMonth() {
            if (this.viewMonth === 11) {
                this.viewMonth = 0;
                this.viewYear += 1;
            } else {
                this.viewMonth += 1;
            }
        },

        selectDate(cell) {
            this.selectedYear = cell.year;
            this.selectedMonth = cell.month;
            this.selectedDay = cell.day;
            this.viewYear = cell.year;
            this.viewMonth = cell.month;
        },

        stepHour(delta) {
            this.hour = (Number(this.hour) + delta + 24) % 24;
        },

        stepMinute(delta) {
            this.minute = (Number(this.minute) + delta + 60) % 60;
        },

        applyTimePreset(preset) {
            this.hour = preset.hour;
            this.minute = preset.minute;
        },

        isPresetActive(preset) {
            return Number(this.hour) === preset.hour && Number(this.minute) === preset.minute;
        },

        setToday() {
            this.selectedYear = this.todayYear;
            this.selectedMonth = this.todayMonth;
            this.selectedDay = this.todayDay;
            this.viewYear = this.todayYear;
            this.viewMonth = this.todayMonth;
        },

        setTomorrowNight() {
            const tomorrow = new Date(this.todayYear, this.todayMonth, this.todayDay + 1);
            this.selectedYear = tomorrow.getFullYear();
            this.selectedMonth = tomorrow.getMonth();
            this.selectedDay = tomorrow.getDate();
            this.viewYear = this.selectedYear;
            this.viewMonth = this.selectedMonth;
            this.hour = 23;
            this.minute = 59;
        },
    };
});

Alpine.start();

// Accessible task card overflow menus (Popover API + Invoker Commands + Focusgroup fallbacks)
document.addEventListener('DOMContentLoaded', () => {
    const triggers = [...document.querySelectorAll('.task-menu-trigger')];
    if (triggers.length === 0) return;

    const supportsPopover = Object.hasOwn(HTMLElement.prototype, 'popover');
    const supportsInvoker = 'commandForElement' in HTMLButtonElement.prototype;
    const supportsAnchor = typeof CSS !== 'undefined' && CSS.supports?.('position-area: block-end');
    const supportsFocusgroup = 'focusGroup' in HTMLElement.prototype;

    const enterOnOpen = new WeakSet();
    let pointerTrigger = null;

    function getMenuItems(container) {
        return [...container.querySelectorAll('a, button')].filter(item => !item.hidden && !item.disabled);
    }

    function positionMenuFallback(menu, trigger) {
        if (supportsAnchor || !trigger) return;

        const rect = trigger.getBoundingClientRect();
        const menuRect = menu.getBoundingClientRect();
        const gap = 6;
        const padding = 8;

        let top = rect.bottom + gap;
        if (top + menuRect.height > window.innerHeight - padding) {
            top = Math.max(padding, rect.top - menuRect.height - gap);
        }

        let left = rect.right - menuRect.width;
        if (left < padding) {
            left = Math.min(rect.left, window.innerWidth - menuRect.width - padding);
        }

        menu.style.top = `${Math.round(top)}px`;
        menu.style.left = `${Math.round(Math.max(padding, left))}px`;
    }

    function closeMenuAndRestore(menu, trigger, { fromPointer = false } = {}) {
        if (!menu) return;

        if (trigger) {
            if (fromPointer) {
                trigger.focus({ focusVisible: false });
            } else {
                trigger.focus();
            }
        }

        if (supportsPopover && menu.matches(':popover-open')) {
            menu.hidePopover();
        } else if (!supportsPopover) {
            menu.hidden = true;
            trigger?.setAttribute('aria-expanded', 'false');
        }
    }

    triggers.forEach(trigger => {
        const menuId = trigger.getAttribute('commandfor');
        const menu = menuId ? document.getElementById(menuId) : null;
        if (!menu) return;

        const focusGroup = menu.querySelector('[focusgroup~="menu"]');

        if (!supportsPopover) {
            menu.removeAttribute('popover');
            menu.hidden = true;
        }

        if (focusGroup && !supportsFocusgroup) {
            focusGroup.setAttribute('role', 'menu');
            focusGroup.querySelectorAll('a, button').forEach(item => {
                if (!item.hasAttribute('role')) {
                    item.setAttribute('role', 'menuitem');
                }
            });

            focusGroup.addEventListener('keydown', event => {
                if (!['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(event.key)) return;
                const items = getMenuItems(focusGroup);
                const current = items.indexOf(document.activeElement);
                if (current < 0 || items.length === 0) return;

                const next = event.key === 'Home'
                    ? 0
                    : event.key === 'End'
                        ? items.length - 1
                        : (current + (event.key === 'ArrowUp' ? -1 : 1) + items.length) % items.length;

                event.preventDefault();
                event.stopImmediatePropagation();
                items[next].focus({ preventScroll: true });
            }, true);
        }

        trigger.addEventListener('pointerdown', event => {
            pointerTrigger = trigger;
            event.preventDefault();
        });

        trigger.addEventListener('keydown', event => {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                enterOnOpen.add(menu);
                const isOpen = supportsPopover ? menu.matches(':popover-open') : !menu.hidden;
                if (!isOpen) {
                    trigger.click();
                } else {
                    getMenuItems(menu)[0]?.focus();
                }
            } else if (event.key === 'Enter' || event.key === ' ') {
                enterOnOpen.add(menu);
            }
        });

        if (!supportsInvoker || !supportsPopover) {
            trigger.addEventListener('click', event => {
                event.preventDefault();
                const isOpen = supportsPopover ? menu.matches(':popover-open') : !menu.hidden;

                if (pointerTrigger !== trigger) {
                    enterOnOpen.add(menu);
                }

                if (isOpen) {
                    closeMenuAndRestore(menu, trigger, { fromPointer: pointerTrigger === trigger });
                } else if (supportsPopover) {
                    try {
                        menu.showPopover({ source: trigger });
                    } catch {
                        menu.showPopover();
                    }
                } else {
                    document.querySelectorAll('.task-card-menu').forEach(other => {
                        if (other !== menu) {
                            other.hidden = true;
                        }
                    });
                    menu.hidden = false;
                    trigger.setAttribute('aria-expanded', 'true');
                    positionMenuFallback(menu, trigger);
                    if (enterOnOpen.has(menu)) {
                        enterOnOpen.delete(menu);
                        getMenuItems(menu)[0]?.focus();
                    }
                }

                pointerTrigger = null;
            });
        }

        if (supportsPopover) {
            menu.addEventListener('toggle', event => {
                const isOpen = event.newState === 'open';
                trigger.setAttribute('aria-expanded', String(isOpen));

                if (isOpen) {
                    positionMenuFallback(menu, trigger);
                    if (enterOnOpen.has(menu)) {
                        enterOnOpen.delete(menu);
                        getMenuItems(menu)[0]?.focus();
                    } else if (pointerTrigger === trigger) {
                        trigger.focus({ focusVisible: false });
                    }
                    pointerTrigger = null;
                }
            });
        }

        menu.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                event.preventDefault();
                closeMenuAndRestore(menu, trigger);
            } else if (event.key === 'Tab') {
                if (supportsPopover && menu.matches(':popover-open')) {
                    menu.hidePopover();
                } else if (!supportsPopover) {
                    menu.hidden = true;
                    trigger.setAttribute('aria-expanded', 'false');
                }
            }
        });
    });

    if (!supportsPopover) {
        document.addEventListener('click', event => {
            if (event.target.closest('.task-menu-trigger, .task-card-menu')) return;
            document.querySelectorAll('.task-card-menu:not([hidden])').forEach(menu => {
                menu.hidden = true;
                const trigger = document.querySelector(`[commandfor="${menu.id}"]`);
                trigger?.setAttribute('aria-expanded', 'false');
            });
        });
    }
});
