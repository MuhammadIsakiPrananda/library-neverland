/**
 * Advanced Search and Filter System
 * Provides powerful search with autocomplete and filter capabilities
 */

class AdvancedSearch {
    constructor(options = {}) {
        this.inputElement = options.input;
        this.resultsContainer = options.results;
        this.searchUrl = options.url;
        this.minChars = options.minChars || 2;
        this.debounceDelay = options.debounceDelay || 300;
        this.onSelect = options.onSelect || (() => {});
        
        this.timeout = null;
        this.currentRequest = null;
        this.selectedIndex = -1;
        
        this.init();
    }

    init() {
        if (!this.inputElement) return;
        
        // Create results dropdown if not exists
        if (!this.resultsContainer) {
            this.resultsContainer = document.createElement('div');
            this.resultsContainer.className = 'search-results';
            this.inputElement.parentElement.appendChild(this.resultsContainer);
        }
        
        // Attach event listeners
        this.inputElement.addEventListener('input', (e) => this.handleInput(e));
        this.inputElement.addEventListener('keydown', (e) => this.handleKeyboard(e));
        this.inputElement.addEventListener('focus', () => this.showResults());
        
        // Close on click outside
        document.addEventListener('click', (e) => {
            if (!this.inputElement.contains(e.target) && !this.resultsContainer.contains(e.target)) {
                this.hideResults();
            }
        });
    }

    handleInput(e) {
        const query = e.target.value.trim();
        
        clearTimeout(this.timeout);
        
        if (query.length < this.minChars) {
            this.hideResults();
            return;
        }
        
        this.inputElement.classList.add('searching');
        
        this.timeout = setTimeout(() => {
            this.search(query);
        }, this.debounceDelay);
    }

    async search(query) {
        // Cancel previous request
        if (this.currentRequest) {
            this.currentRequest.abort();
        }
        
        const controller = new AbortController();
        this.currentRequest = controller;
        
        try {
            const url = new URL(this.searchUrl, window.location.origin);
            url.searchParams.set('q', query);
            
            const response = await fetch(url.toString(), {
                signal: controller.signal
            });
            
            const data = await response.json();
            this.displayResults(data);
            
        } catch (error) {
            if (error.name !== 'AbortError') {
                console.error('Search error:', error);
                this.showError();
            }
        } finally {
            this.inputElement.classList.remove('searching');
        }
    }

    displayResults(results) {
        this.selectedIndex = -1;
        
        if (!results || results.length === 0) {
            this.showEmpty();
            return;
        }
        
        const html = results.map((item, index) => `
            <div class="search-result-item" data-index="${index}">
                ${this.formatResult(item)}
            </div>
        `).join('');
        
        this.resultsContainer.innerHTML = html;
        this.resultsContainer.classList.add('show');
        
        // Add click listeners
        this.resultsContainer.querySelectorAll('.search-result-item').forEach((item, index) => {
            item.addEventListener('click', () => {
                this.selectResult(results[index]);
            });
        });
    }

    formatResult(item) {
        // Override this method to customize result display
        return `
            <div class="result-title">${this.highlight(item.title || item.name)}</div>
            ${item.subtitle ? `<div class="result-subtitle">${item.subtitle}</div>` : ''}
        `;
    }

    highlight(text) {
        const query = this.inputElement.value.trim();
        if (!query) return text;
        
        const regex = new RegExp(`(${query})`, 'gi');
        return text.replace(regex, '<mark>$1</mark>');
    }

    showEmpty() {
        this.resultsContainer.innerHTML = `
            <div class="search-empty">
                <i data-lucide="search-x"></i>
                <p>Tidak ada hasil ditemukan</p>
            </div>
        `;
        this.resultsContainer.classList.add('show');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    showError() {
        this.resultsContainer.innerHTML = `
            <div class="search-error">
                <i data-lucide="alert-circle"></i>
                <p>Terjadi kesalahan. Coba lagi.</p>
            </div>
        `;
        this.resultsContainer.classList.add('show');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    showResults() {
        if (this.resultsContainer.children.length > 0) {
            this.resultsContainer.classList.add('show');
        }
    }

    hideResults() {
        this.resultsContainer.classList.remove('show');
    }

    handleKeyboard(e) {
        const items = this.resultsContainer.querySelectorAll('.search-result-item');
        
        if (!items.length) return;
        
        switch(e.key) {
            case 'ArrowDown':
                e.preventDefault();
                this.selectedIndex = Math.min(this.selectedIndex + 1, items.length - 1);
                this.updateSelection(items);
                break;
                
            case 'ArrowUp':
                e.preventDefault();
                this.selectedIndex = Math.max(this.selectedIndex - 1, -1);
                this.updateSelection(items);
                break;
                
            case 'Enter':
                e.preventDefault();
                if (this.selectedIndex >= 0) {
                    items[this.selectedIndex].click();
                }
                break;
                
            case 'Escape':
                this.hideResults();
                break;
        }
    }

    updateSelection(items) {
        items.forEach((item, index) => {
            if (index === this.selectedIndex) {
                item.classList.add('selected');
                item.scrollIntoView({ block: 'nearest' });
            } else {
                item.classList.remove('selected');
            }
        });
    }

    selectResult(item) {
        this.onSelect(item);
        this.hideResults();
    }

    clear() {
        this.inputElement.value = '';
        this.hideResults();
    }
}

/**
 * Filter Manager
 * Manages multiple filter options and state
 */
class FilterManager {
    constructor(options = {}) {
        this.filterOptions = options.filters || {};
        this.onChange = options.onChange || (() => {});
        this.activeFilters = {};
        
        this.init();
    }

    init() {
        // Initialize filter UI
        this.createFilterUI();
    }

    createFilterUI() {
        const container = document.getElementById('filter-container');
        if (!container) return;
        
        Object.entries(this.filterOptions).forEach(([key, config]) => {
            const filter = this.createFilter(key, config);
            container.appendChild(filter);
        });
    }

    createFilter(key, config) {
        const div = document.createElement('div');
        div.className = 'filter-group';
        
        const label = document.createElement('label');
        label.textContent = config.label;
        label.className = 'filter-label';
        
        let input;
        
        if (config.type === 'select') {
            input = document.createElement('select');
            input.className = 'form-control';
            
            const defaultOption = document.createElement('option');
            defaultOption.value = '';
            defaultOption.textContent = `Semua ${config.label}`;
            input.appendChild(defaultOption);
            
            config.options.forEach(opt => {
                const option = document.createElement('option');
                option.value = opt.value;
                option.textContent = opt.label;
                input.appendChild(option);
            });
            
        } else if (config.type === 'checkbox') {
            input = document.createElement('input');
            input.type = 'checkbox';
            input.className = 'filter-checkbox';
        }
        
        input.addEventListener('change', (e) => {
            this.updateFilter(key, e.target.value || e.target.checked);
        });
        
        div.appendChild(label);
        div.appendChild(input);
        
        return div;
    }

    updateFilter(key, value) {
        if (value === '' || value === false) {
            delete this.activeFilters[key];
        } else {
            this.activeFilters[key] = value;
        }
        
        this.onChange(this.activeFilters);
    }

    getFilters() {
        return this.activeFilters;
    }

    clearFilters() {
        this.activeFilters = {};
        document.querySelectorAll('.filter-group select').forEach(select => {
            select.value = '';
        });
        document.querySelectorAll('.filter-checkbox').forEach(checkbox => {
            checkbox.checked = false;
        });
        this.onChange(this.activeFilters);
    }
}

// Export
window.AdvancedSearch = AdvancedSearch;
window.FilterManager = FilterManager;
