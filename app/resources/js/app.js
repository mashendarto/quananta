import './bootstrap';

import Alpine from 'alpinejs';
import { initAnalytics } from './analytics';

// Shared plugins and window.Alpine are registered once by bootstrap.
Alpine.start();

// No-op unless the server rendered a GA config block (consent-aware).
initAnalytics();
