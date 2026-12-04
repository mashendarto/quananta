import Alpine from 'alpinejs';

/**
 * Block editor for Page/Service content blocks.
 *
 * Client-side state is the source of truth while editing; the full block
 * list is serialized into a hidden `content_blocks` input on every change
 * and submitted with the surrounding form.
 */
Alpine.data('blockEditor', (initialBlocks = [], types = {}) => ({
    blocks: Array.isArray(initialBlocks) ? initialBlocks : [],
    types: types ?? {},
    dragIndex: null,
    dragOverIndex: null,
    expanded: {},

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
}));
