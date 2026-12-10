import Alpine from 'alpinejs';

/**
 * Main navigation editor.
 *
 * Same shape as the block editor: the component owns the list while editing
 * and serializes it into a hidden `menu` input on every change. Labels are
 * edited per locale; the link is one <select> value (`route:blog`,
 * `page:about`, `services`, or `url`) so the editor never has to manage a
 * separate type field.
 */
Alpine.data('mainMenuEditor', (initialItems = [], rootGroups = {}, childGroups = {}, limits = {}) => ({
    items: Array.isArray(initialItems) ? initialItems : [],
    rootGroups: rootGroups ?? {},
    childGroups: childGroups ?? {},
    maxItems: limits.maxItems ?? 8,
    maxChildren: limits.maxChildren ?? 8,
    open: {},

    get canAddItem() {
        return this.items.length < this.maxItems;
    },

    itemLinkGroups() {
        return this.groupsToArray(this.rootGroups);
    },

    childLinkGroups() {
        return this.groupsToArray(this.childGroups);
    },

    /**
     * x-for cannot iterate a plain object, so optgroups are converted to a
     * stable list first. PHP keys stay meaningful for the payload.
     */
    groupsToArray(groups) {
        return Object.entries(groups ?? {}).map(([label, options]) => ({
            label,
            options: Array.isArray(options) ? options : [],
        }));
    },

    isOpen(id) {
        return this.open[id] ?? false;
    },

    toggle(id) {
        this.open = { ...this.open, [id]: ! this.isOpen(id) };
    },

    isAutoServices(item) {
        return item.link === 'services';
    },

    isCustomUrl(item) {
        return item.link === 'url';
    },

    canAddChild(item) {
        return ! this.isAutoServices(item) && (item.children ?? []).length < this.maxChildren;
    },

    addItem() {
        if (! this.canAddItem) {
            return;
        }

        const id = this.newId('item');

        this.items.push({
            id,
            label: { id: '', en: '' },
            link: 'route:home',
            custom_url: '',
            children: [],
        });

        this.open = { ...this.open, [id]: true };
    },

    removeItem(index) {
        this.items.splice(index, 1);
    },

    moveItem(from, to) {
        if (from === to || from < 0 || to < 0 || from >= this.items.length || to >= this.items.length) {
            return;
        }

        const [moved] = this.items.splice(from, 1);
        this.items.splice(to, 0, moved);
    },

    moveUp(index) {
        this.moveItem(index, index - 1);
    },

    moveDown(index) {
        this.moveItem(index, index + 1);
    },

    addChild(item) {
        if (! this.canAddChild(item)) {
            return;
        }

        item.children = item.children ?? [];
        item.children.push({
            id: this.newId('sub'),
            label: { id: '', en: '' },
            link: 'route:services',
            custom_url: '',
        });
    },

    removeChild(item, index) {
        item.children.splice(index, 1);
    },

    moveChild(item, from, to) {
        const children = item.children ?? [];

        if (from === to || from < 0 || to < 0 || from >= children.length || to >= children.length) {
            return;
        }

        const [moved] = children.splice(from, 1);
        children.splice(to, 0, moved);
    },

    newId(prefix) {
        return prefix + '-' + Math.random().toString(36).slice(2, 10);
    },

    /**
     * Convert the client state into the payload the server validates:
     * `link` splits back into `type`/`target`, and the custom URL wins when
     * the "URL lain" option is selected.
     */
    payload() {
        const mapItem = (item, isChild) => {
            const link = item.link ?? 'route:home';
            let type = 'route';
            let target = '';

            if (link === 'services' && ! isChild) {
                type = 'services';
                target = 'services';
            } else if (link === 'url') {
                type = 'url';
                target = (item.custom_url ?? '').trim();
            } else if (link.startsWith('page:')) {
                type = 'page';
                target = link.slice(5);
            } else if (link.startsWith('route:')) {
                type = 'route';
                target = link.slice(6);
            }

            const normalized = {
                id: item.id,
                label: {
                    id: (item.label?.id ?? '').trim(),
                    en: (item.label?.en ?? '').trim(),
                },
                type,
                target,
            };

            if (! isChild && type !== 'services') {
                normalized.children = (item.children ?? []).map((child) => mapItem(child, true));
            }

            if (isChild) {
                normalized.emphasis = !! item.emphasis;
            }

            return normalized;
        };

        return JSON.stringify(this.items.map((item) => mapItem(item, false)));
    },

    syncPayload() {
        if (this.$refs.json) {
            this.$refs.json.value = this.payload();
        }
    },
}));
