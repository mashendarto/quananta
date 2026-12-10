import axios from 'axios';
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';
import intersect from '@alpinejs/intersect';
import mask from '@alpinejs/mask';
import morph from '@alpinejs/morph';
import persist from '@alpinejs/persist';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

Alpine.plugin(collapse);
Alpine.plugin(focus);
Alpine.plugin(intersect);
Alpine.plugin(mask);
Alpine.plugin(morph);
Alpine.plugin(persist);

window.Alpine = Alpine;

// Note: do NOT call Alpine.start() here. Entry points (resources/js/app.js,
// resources/js/admin/app.js) import this file first and must register their
// Alpine components (e.g. blockEditor) before starting Alpine. Starting here
// would process the DOM before those registrations land.