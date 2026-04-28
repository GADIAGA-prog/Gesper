import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

class GesperEnhancedSelect {
    constructor(select) {
        this.select = select;
        this.wrapper = null;
        this.button = null;
        this.panel = null;
        this.searchInput = null;
        this.list = null;
        this.isOpen = false;
        this.highlightedIndex = -1;
        this.optionElements = [];
        this.observer = null;

        this.init();
    }

    init() {
        if (this.select.dataset.gesperEnhanced === 'true') {
            return;
        }

        this.select.dataset.gesperEnhanced = 'true';
        this.select.classList.add('gesper-select-native');

        this.wrapper = document.createElement('div');
        this.wrapper.className = 'gesper-enhanced-select';

        this.button = document.createElement('button');
        this.button.type = 'button';
        this.button.className = this.select.className.replace('gesper-select-native', '').trim() || 'gesper-select';
        this.button.setAttribute('aria-haspopup', 'listbox');
        this.button.setAttribute('aria-expanded', 'false');

        this.panel = document.createElement('div');
        this.panel.className = 'gesper-enhanced-select-panel hidden';

        this.searchInput = document.createElement('input');
        this.searchInput.type = 'text';
        this.searchInput.className = 'gesper-enhanced-select-search';
        this.searchInput.placeholder = 'Rechercher...';

        this.list = document.createElement('div');
        this.list.className = 'gesper-enhanced-select-list';
        this.list.setAttribute('role', 'listbox');

        this.panel.appendChild(this.searchInput);
        this.panel.appendChild(this.list);

        const parent = this.select.parentNode;
        parent.insertBefore(this.wrapper, this.select);
        this.wrapper.appendChild(this.button);
        this.wrapper.appendChild(this.select);
        this.wrapper.appendChild(this.panel);

        this.renderOptions();
        this.syncButtonLabel();
        this.bindEvents();
        this.observeSelect();
    }

    bindEvents() {
        this.button.addEventListener('click', () => {
            this.toggle();
        });

        this.searchInput.addEventListener('input', () => {
            this.renderOptions(this.searchInput.value);
        });

        this.searchInput.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                this.moveHighlight(1);
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                this.moveHighlight(-1);
            } else if (event.key === 'Enter') {
                event.preventDefault();
                this.selectHighlighted();
            } else if (event.key === 'Escape') {
                event.preventDefault();
                this.close();
            }
        });

        this.select.addEventListener('change', () => {
            this.syncButtonLabel();
            this.renderOptions(this.searchInput.value);
        });

        document.addEventListener('click', (event) => {
            if (!this.wrapper.contains(event.target)) {
                this.close();
            }
        });
    }

    observeSelect() {
        this.observer = new MutationObserver(() => {
            this.renderOptions(this.searchInput.value);
            this.syncButtonLabel();
        });

        this.observer.observe(this.select, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['selected', 'disabled', 'label'],
        });
    }

    getOptions() {
        return Array.from(this.select.options).map((option, index) => ({
            index,
            value: option.value,
            label: option.textContent.trim(),
            selected: option.selected,
            disabled: option.disabled,
        }));
    }

    renderOptions(filter = '') {
        const normalizedFilter = filter.trim().toLowerCase();
        const options = this.getOptions().filter((option) =>
            option.label.toLowerCase().includes(normalizedFilter)
        );

        this.list.innerHTML = '';
        this.optionElements = [];
        this.highlightedIndex = options.findIndex((option) => option.selected && !option.disabled);

        if (options.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'gesper-enhanced-select-empty';
            empty.textContent = 'Aucun resultat';
            this.list.appendChild(empty);
            return;
        }

        options.forEach((option, visibleIndex) => {
            const optionElement = document.createElement('button');
            optionElement.type = 'button';
            optionElement.className = 'gesper-enhanced-select-option';
            optionElement.setAttribute('role', 'option');
            optionElement.dataset.optionIndex = String(option.index);

            if (option.selected) {
                optionElement.classList.add('is-selected');
            }

            if (visibleIndex === this.highlightedIndex) {
                optionElement.classList.add('is-active');
            }

            if (option.disabled) {
                optionElement.disabled = true;
                optionElement.classList.add('opacity-50', 'cursor-not-allowed');
            }

            const label = document.createElement('span');
            label.textContent = option.label || 'Selectionner';

            optionElement.appendChild(label);

            optionElement.addEventListener('click', () => {
                if (option.disabled) {
                    return;
                }

                this.select.value = option.value;
                this.select.dispatchEvent(new Event('change', { bubbles: true }));
                this.close();
            });

            this.list.appendChild(optionElement);
            this.optionElements.push(optionElement);
        });

        if (this.highlightedIndex < 0 && this.optionElements.length > 0) {
            this.highlightedIndex = 0;
            this.optionElements[0].classList.add('is-active');
        }
    }

    moveHighlight(step) {
        if (this.optionElements.length === 0) {
            return;
        }

        this.highlightedIndex = this.highlightedIndex < 0 ? 0 : this.highlightedIndex + step;

        if (this.highlightedIndex < 0) {
            this.highlightedIndex = this.optionElements.length - 1;
        }

        if (this.highlightedIndex >= this.optionElements.length) {
            this.highlightedIndex = 0;
        }

        this.optionElements.forEach((element, index) => {
            element.classList.toggle('is-active', index === this.highlightedIndex);
        });

        this.optionElements[this.highlightedIndex]?.scrollIntoView({ block: 'nearest' });
    }

    selectHighlighted() {
        if (this.highlightedIndex < 0 || !this.optionElements[this.highlightedIndex]) {
            return;
        }

        this.optionElements[this.highlightedIndex].click();
    }

    syncButtonLabel() {
        const selectedOption = this.select.options[this.select.selectedIndex];
        const label = selectedOption?.textContent?.trim() || this.select.dataset.placeholder || 'Selectionner';

        this.button.innerHTML = `
            <span class="block truncate text-left">${label}</span>
            <span class="ml-3 text-slate-400">&#9662;</span>
        `;
        this.button.classList.add('flex', 'items-center', 'justify-between');
    }

    open() {
        this.isOpen = true;
        this.panel.classList.remove('hidden');
        this.button.setAttribute('aria-expanded', 'true');
        this.searchInput.value = '';
        this.renderOptions();
        queueMicrotask(() => this.searchInput.focus());
    }

    close() {
        this.isOpen = false;
        this.panel.classList.add('hidden');
        this.button.setAttribute('aria-expanded', 'false');
    }

    toggle() {
        if (this.isOpen) {
            this.close();
            return;
        }

        document.querySelectorAll('select[data-gesper-enhanced="true"]').forEach((select) => {
            if (select !== this.select && select._gesperEnhancedInstance) {
                select._gesperEnhancedInstance.close();
            }
        });

        this.open();
    }
}

function initEnhancedSelects() {
    document.querySelectorAll('select:not([multiple])').forEach((select) => {
        if (select.dataset.nativeSelect === 'true') {
            return;
        }

        const instance = new GesperEnhancedSelect(select);
        select._gesperEnhancedInstance = instance;
    });
}

document.addEventListener('DOMContentLoaded', initEnhancedSelects);

