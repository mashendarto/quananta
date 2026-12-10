import Alpine from 'alpinejs';

/**
 * Shared media library dialog.
 *
 * Any admin form can ask for an image without knowing where it will be stored:
 *
 *   @click="$dispatch('media-picker:open', {
 *       apply: (item) => { field = item.url },
 *       trigger: $el,
 *   })"
 *
 * The picker returns { url, thumb, alt, name }. It can upload a new file into
 * the library, which is why the dialog is mounted once per page instead of
 * once per field.
 */
Alpine.data('mediaPicker', () => ({
    open: false,
    loading: false,
    uploading: false,
    error: '',
    items: [],
    query: '',
    apply: null,
    trigger: null,
    searchTimer: null,

    pickerUrl() {
        return this.$el.dataset.pickerUrl ?? '';
    },

    uploadUrl() {
        return this.$el.dataset.uploadUrl ?? '';
    },

    openPicker(detail = {}) {
        this.apply = typeof detail.apply === 'function' ? detail.apply : null;
        this.trigger = detail.trigger ?? null;
        this.open = true;
        this.error = '';

        if (this.items.length === 0) {
            this.load();
        }

        this.$nextTick(() => this.$refs.search?.focus());
    },

    close() {
        this.open = false;
        this.apply = null;

        this.$nextTick(() => this.trigger?.focus?.());
    },

    search() {
        clearTimeout(this.searchTimer);
        this.searchTimer = setTimeout(() => this.load(), 250);
    },

    async load() {
        this.loading = true;
        this.error = '';

        try {
            const url = new URL(this.pickerUrl(), window.location.origin);
            url.searchParams.set('q', this.query);

            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' },
            });

            if (! response.ok) {
                throw new Error('Request failed');
            }

            const payload = await response.json();
            this.items = Array.isArray(payload.items) ? payload.items : [];
        } catch {
            this.error = 'Pustaka media tidak dapat dimuat. Coba lagi.';
            this.items = [];
        } finally {
            this.loading = false;
        }
    },

    choose(item) {
        if (this.apply) {
            this.apply(item);
        }

        this.close();
    },

    async upload(event) {
        const file = event.target.files?.[0];

        if (! file) {
            return;
        }

        this.uploading = true;
        this.error = '';

        const body = new FormData;
        body.append('file', file);

        try {
            const response = await fetch(this.uploadUrl(), {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                },
                body,
            });

            if (! response.ok) {
                // The server answers validation failures with a JSON error bag.
                const payload = await response.json().catch(() => ({}));
                throw new Error(payload.message ?? 'Unggah gagal.');
            }

            const payload = await response.json();
            const item = payload.item;

            this.items = [item, ...this.items];
            this.choose(item);
        } catch (error) {
            this.error = error.message ?? 'Unggah gagal.';
        } finally {
            this.uploading = false;
            event.target.value = '';
        }
    },
}));