import { expect, test, vi } from 'vitest';

// Exercise the real startup path: mocks would hide duplicate plugin registration.
vi.unmock('alpinejs');
vi.unmock('axios');

test('public entry point starts Alpine and activates menu interactions', async () => {
    document.body.innerHTML = `
        <header x-data="{ mobileMenuOpen: false }">
            <button type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-controls="mobile-navigation">Menu</button>
            <nav id="mobile-navigation" x-cloak x-show="mobileMenuOpen">
                <a href="/about">Tentang</a>
            </nav>
        </header>
    `;

    const button = document.querySelector('button');
    const panel = document.querySelector('nav');

    try {
        await import('../app');

        await vi.waitFor(() => {
            expect(panel.hasAttribute('x-cloak')).toBe(false);
            expect(panel.style.display).toBe('none');
            expect(button.getAttribute('aria-expanded')).toBe('false');
        });

        button.click();
        await vi.waitFor(() => {
            expect(button.getAttribute('aria-expanded')).toBe('true');
            expect(panel.style.display).not.toBe('none');
        });

        button.click();
        await vi.waitFor(() => {
            expect(button.getAttribute('aria-expanded')).toBe('false');
            expect(panel.style.display).toBe('none');
        });
    } finally {
        window.Alpine.stopObservingMutations();
        window.Alpine.destroyTree(document.body);
        document.body.innerHTML = '';
    }
});
