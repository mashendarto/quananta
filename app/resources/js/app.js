import './bootstrap';

import Alpine from 'alpinejs';
import { initAnalytics } from './analytics';
import { registerChrome } from './chrome';

// Shared plugins and window.Alpine are registered once by bootstrap.
registerChrome(Alpine);
Alpine.start();

// No-op unless the server rendered a GA config block (consent-aware).
initAnalytics();
