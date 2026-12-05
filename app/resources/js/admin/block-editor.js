import Alpine from 'alpinejs';

/**
 * Block editor for Page/Service content blocks.
 *
 * Client-side state is the source of truth while editing; the full block
 * list is serialized into a hidden `content_blocks` input on every change
 * and submitted with the surrounding form.
 */
Alpine.data('blockEditor', (initialBlocks = [], types = {}, options = {}) => ({
    blocks: Array.isArray(initialBlocks) ? initialBlocks : [],
    types: types ?? {},
    dragIndex: null,
    dragOverIndex: null,
    expanded: {},
    previewUrl: options.previewUrl ?? '',
    showPreview: false,
    previewHtml: '',
    previewLoading: false,
    previewError: '',
    previewTimer: null,

    get isEmpty() {
        return this.blocks.length === 0;
    },

    blockLabel(type) {
        return this.types[type]?.label ?? type;
    },

    blockIcon(type) {
        return this.types[type]?.icon ?? 'heroicons-o-square-3-stack-3d';
    },

    fieldsFor(type) {
        return this.types[type]?.fields ?? [];
    },

    categories() {
        const seen = [];

        for (const definition of Object.values(this.types)) {
            if (! seen.includes(definition.category)) {
                seen.push(definition.category);
            }
        }

        return seen;
    },

    typesInCategory(category) {
        return Object.entries(this.types)
            .filter(([, definition]) => definition.category === category)
            .map(([type, definition]) => ({ type, ...definition }));
    },

    addBlock(type) {
        const definition = this.types[type];

        if (! definition) {
            return;
        }

        this.blocks.push({
            id: crypto.randomUUID(),
            type,
            data: { ...definition.defaults },
        });

        this.expanded = { ...this.expanded, [this.blocks[this.blocks.length - 1].id]: true };
    },

    removeBlock(index) {
        if (index < 0 || index >= this.blocks.length) {
            return;
        }

        this.blocks.splice(index, 1);
    },

    toggleExpanded(id) {
        this.expanded = { ...this.expanded, [id]: ! this.expanded[id] };
    },

    isExpanded(id) {
        return this.expanded[id] ?? false;
    },

    moveBlock(from, to) {
        if (from === to) {
            return;
        }

        if (from < 0 || from >= this.blocks.length || to < 0 || to >= this.blocks.length) {
            return;
        }

        const [moved] = this.blocks.splice(from, 1);
        this.blocks.splice(to, 0, moved);
    },

    moveUp(index) {
        this.moveBlock(index, index - 1);
    },

    moveDown(index) {
        this.moveBlock(index, index + 1);
    },

    onDragStart(index, event) {
        this.dragIndex = index;
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', String(index));
    },

    onDragOver(index, event) {
        event.preventDefault();
        event.dataTransfer.dropEffect = 'move';
        this.dragOverIndex = index;
    },

    onDragLeave() {
        this.dragOverIndex = null;
    },

    onDrop(index, event) {
        event.preventDefault();

        if (this.dragIndex !== null) {
            this.moveBlock(this.dragIndex, index);
        }

        this.dragIndex = null;
        this.dragOverIndex = null;
    },

    syncPayload() {
        this.$refs.json.value = JSON.stringify(this.blocks);
    },

    togglePreview() {
        this.showPreview = ! this.showPreview;

        if (this.showPreview) {
            this.fetchPreview();
        }
    },

    schedulePreview() {
        if (! this.showPreview) {
            return;
        }

        clearTimeout(this.previewTimer);
        this.previewTimer = setTimeout(() => this.fetchPreview(), 400);
    },

    async fetchPreview() {
        if (! this.previewUrl) {
            return;
        }

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

        this.previewLoading = true;
        this.previewError = '';

        try {
            const response = await fetch(this.previewUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf ?? '',
                },
                body: JSON.stringify({ content_blocks: JSON.stringify(this.blocks) }),
            });

            if (! response.ok) {
                throw new Error('Request failed');
            }

            const payload = await response.json();

            this.previewHtml = payload.html ?? '';

            // Injected markup contains Alpine components (accordion, tabs);
            // re-initialize the tree so they become interactive.
            this.$nextTick(() => {
                const panel = document.querySelector('[data-preview-panel]');

                if (panel) {
                    Alpine.destroyTree(panel);
                    Alpine.initTree(panel);
                }
            });
        } catch {
            this.previewHtml = '';
            this.previewError = 'Pratinjau tidak dapat dimuat. Coba lagi.';
        } finally {
            this.previewLoading = false;
        }
    },
}));
