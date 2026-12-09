/**
 * Shared state for the public chrome: the desktop dropdowns and the full-screen
 * mobile menu.
 *
 * The state lives in an Alpine store instead of a component because the header
 * and the mobile dialog are separate partials, and the layout needs to know
 * whether the dialog is open so it can mark <main> and the footer inert.
 */

const chrome = {
    mobileOpen: false,
    mobileSection: null,
    openDropdown: null,
    closeTimer: null,
    openTimer: null,
    lastFocused: null,

    toggleMobile() {
        this.mobileOpen ? this.closeMobile() : this.openMobile();
    },

    openMobile() {
        this.lastFocused = document.activeElement;
        this.mobileSection = null;
        this.mobileOpen = true;
        document.body.classList.add('menu-open');
    },

    closeMobile() {
        if (!this.mobileOpen) return;

        this.mobileOpen = false;
        document.body.classList.remove('menu-open');

        const previous = this.lastFocused;
        this.lastFocused = null;

        // Wait for x-show to remove the dialog before returning focus, otherwise
        // the browser refuses to focus an element inside a hidden subtree.
        if (previous && typeof previous.focus === 'function') {
            window.setTimeout(() => previous.focus(), 0);
        }
    },

    toggleSection(name) {
        this.mobileSection = this.mobileSection === name ? null : name;
    },

    openMenu(name) {
        window.clearTimeout(this.closeTimer);
        window.clearTimeout(this.openTimer);
        this.openDropdown = name;
    },

    // Hovering waits before opening so a click on the trigger is not undone by
    // a hover that had already opened the panel. Mouse clicks always open;
    // keyboard activation (detail 0) toggles so Enter/Space can close it too.
    scheduleOpen(name) {
        window.clearTimeout(this.closeTimer);
        window.clearTimeout(this.openTimer);
        this.openTimer = window.setTimeout(() => {
            this.openDropdown = name;
        }, 120);
    },

    triggerMenu(name, event) {
        window.clearTimeout(this.openTimer);

        if (event && event.detail === 0) {
            this.openDropdown = this.openDropdown === name ? null : name;

            return;
        }

        this.openDropdown = name;
    },

    toggleMenu(name) {
        window.clearTimeout(this.closeTimer);
        window.clearTimeout(this.openTimer);
        this.openDropdown = this.openDropdown === name ? null : name;
    },

    scheduleClose() {
        window.clearTimeout(this.closeTimer);
        window.clearTimeout(this.openTimer);
        this.closeTimer = window.setTimeout(() => {
            this.openDropdown = null;
        }, 120);
    },

    cancelClose() {
        window.clearTimeout(this.closeTimer);
    },

    closeMenu() {
        window.clearTimeout(this.closeTimer);
        window.clearTimeout(this.openTimer);
        this.openDropdown = null;
    },

    closeAll() {
        this.closeMenu();
        this.closeMobile();
    },
};

/**
 * Keeps Tab inside the open dialog. The background is inert, but browser
 * chrome can still receive focus without this.
 */
window.trapFocus = (event, container) => {
    if (!container) return;

    const focusable = [
        ...container.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
        ),
    ].filter(element => element.offsetParent !== null);

    if (focusable.length === 0) {
        event.preventDefault();
        return;
    }

    const first = focusable[0];
    const last = focusable[focusable.length - 1];
    const active = document.activeElement;

    if (event.shiftKey && (active === first || !container.contains(active))) {
        event.preventDefault();
        last.focus();

        return;
    }

    if (!event.shiftKey && (active === last || !container.contains(active))) {
        event.preventDefault();
        first.focus();
    }
};

export function registerChrome(Alpine) {
    Alpine.store('chrome', chrome);

    // A resize past the desktop breakpoint leaves the dialog covering a page
    // whose navigation is now visible. Close it instead of leaving a stale
    // overlay on screen.
    window.addEventListener('resize', () => {
        if (window.matchMedia('(min-width: 1024px)').matches) {
            Alpine.store('chrome').closeMobile();
        }
    });
}
