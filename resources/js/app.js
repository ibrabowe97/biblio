import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';

window.Alpine = Alpine;
window.refreshIcons = () => createIcons({ icons });

Alpine.data('smartSelect', (config) => ({
    options: Array.isArray(config.options) ? config.options : [],
    selectedId: config.selectedId !== undefined && config.selectedId !== null ? String(config.selectedId) : '',
    allowEmpty: Boolean(config.allowEmpty),
    emptyLabel: config.emptyLabel || 'Toutes les options',
    invalidMessage: config.invalidMessage || 'Aucune correspondance trouvée : veuillez sélectionner une valeur dans la liste.',
    query: '',
    open: false,
    highlightedIndex: -1,
    invalidError: '',

    init() {
        const current = this.findById(this.selectedId);
        if (current) {
            this.query = current.label;
        } else {
            this.selectedId = '';
            this.query = '';
        }
    },

    normalize(value) {
        return String(value ?? '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();
    },

    findById(id) {
        if (id === '' || id === null || id === undefined) {
            return null;
        }

        return this.options.find((option) => String(option.id) === String(id)) || null;
    },

    get filteredOptions() {
        const normalizedQuery = this.normalize(this.query);
        const current = this.findById(this.selectedId);

        if (normalizedQuery === '' || (current && current.label === this.query)) {
            return this.options;
        }

        return this.options.filter((option) => this.normalize(option.label).includes(normalizedQuery));
    },

    onFocus() {
        this.open = true;
        this.highlightedIndex = this.filteredOptions.length > 0 ? 0 : -1;
    },

    onInput() {
        this.open = true;
        this.invalidError = '';
        const current = this.findById(this.selectedId);
        if (!current || current.label !== this.query) {
            this.selectedId = '';
        }
        this.highlightedIndex = this.filteredOptions.length > 0 ? 0 : -1;
    },

    select(option) {
        this.selectedId = String(option.id);
        this.query = option.label;
        this.invalidError = '';
        this.open = false;
        this.highlightedIndex = -1;
    },

    clearSelection() {
        this.selectedId = '';
        this.query = '';
        this.invalidError = '';
        this.open = false;
        this.highlightedIndex = -1;
    },

    onKeydown(event) {
        if (event.key === 'ArrowDown') {
            event.preventDefault();
            if (!this.open) {
                this.open = true;
            }
            if (this.filteredOptions.length > 0) {
                this.highlightedIndex = (this.highlightedIndex + 1) % this.filteredOptions.length;
            }
            return;
        }

        if (event.key === 'ArrowUp') {
            event.preventDefault();
            if (!this.open) {
                this.open = true;
            }
            if (this.filteredOptions.length > 0) {
                this.highlightedIndex = (this.highlightedIndex - 1 + this.filteredOptions.length) % this.filteredOptions.length;
            }
            return;
        }

        if (event.key === 'Enter' && this.open) {
            event.preventDefault();
            const list = this.filteredOptions;
            if (list.length > 0) {
                const idx = this.highlightedIndex >= 0 && this.highlightedIndex < list.length ? this.highlightedIndex : 0;
                this.select(list[idx]);
            } else {
                this.validateOnLeave();
            }
            return;
        }

        if (event.key === 'Escape') {
            this.open = false;
            const current = this.findById(this.selectedId);
            this.query = current ? current.label : '';
            this.highlightedIndex = -1;
        }
    },

    validateOnLeave() {
        this.open = false;
        this.highlightedIndex = -1;

        if (this.query.trim() === '') {
            this.selectedId = '';
            this.query = '';
            this.invalidError = '';
            return;
        }

        const current = this.findById(this.selectedId);
        if (!current || current.label !== this.query) {
            const exactMatch = this.options.find(
                (option) => this.normalize(option.label) === this.normalize(this.query)
            );

            if (exactMatch) {
                this.select(exactMatch);
            } else {
                this.selectedId = '';
                this.query = '';
                this.invalidError = this.invalidMessage;
            }
        } else {
            this.invalidError = '';
        }
    },
}));

document.addEventListener('DOMContentLoaded', () => {
    window.refreshIcons();
});

Alpine.start();
