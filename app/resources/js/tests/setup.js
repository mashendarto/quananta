import { vi } from 'vitest';

// Mock Alpine.js for testing
vi.mock('alpinejs', () => ({
    default: {
        plugin: vi.fn(),
        start: vi.fn(),
        data: vi.fn(),
        store: vi.fn(),
        version: '3.17.6',
    },
}));

// Mock window.Alpine
Object.defineProperty(window, 'Alpine', {
    value: {
        plugin: vi.fn(),
        start: vi.fn(),
        data: vi.fn(),
        store: vi.fn(),
    },
    writable: true,
});

// Mock axios
import axios from 'axios';
vi.mock('axios', () => ({
    default: {
        create: vi.fn(() => ({
            get: vi.fn(),
            post: vi.fn(),
            put: vi.fn(),
            delete: vi.fn(),
            interceptors: {
                request: { use: vi.fn() },
                response: { use: vi.fn() },
            },
        })),
        get: vi.fn(),
        post: vi.fn(),
        put: vi.fn(),
        delete: vi.fn(),
    },
}));

window.axios = axios;

// Mock matchMedia for components that use it
Object.defineProperty(window, 'matchMedia', {
    writable: true,
    value: vi.fn().mockImplementation(query => ({
        matches: false,
        media: query,
        onchange: null,
        addListener: vi.fn(),
        removeListener: vi.fn(),
        addEventListener: vi.fn(),
        removeEventListener: vi.fn(),
        dispatchEvent: vi.fn(),
    })),
});

// Mock IntersectionObserver for @alpinejs/intersect
class MockIntersectionObserver {
    observe = vi.fn();
    unobserve = vi.fn();
    disconnect = vi.fn();
    takeRecords = vi.fn();
    thresholds = [];
    root = null;
    rootMargin = '';
}

Object.defineProperty(window, 'IntersectionObserver', {
    writable: true,
    value: MockIntersectionObserver,
});

// Mock ResizeObserver
class MockResizeObserver {
    observe = vi.fn();
    unobserve = vi.fn();
    disconnect = vi.fn();
}

Object.defineProperty(window, 'ResizeObserver', {
    writable: true,
    value: MockResizeObserver,
});