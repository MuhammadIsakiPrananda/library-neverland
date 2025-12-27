// Dashboard Enhancement Utilities

/**
 * Animated Counter
 * Provides smooth number counting animation
 */
class AnimatedCounter {
    /**
     * Animate a number from start to end
     * @param {HTMLElement} element - Target element
     * @param {number} end - End value
     * @param {number} duration - Duration in milliseconds
     * @param {number} start - Start value (default: 0)
     */
    static count(element, end, duration = 2000, start = 0) {
        const range = end - start;
        const increment = range / (duration / 16);
        let current = start;
        
        const timer = setInterval(() => {
            current += increment;
            
            if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
                current = end;
                clearInterval(timer);
            }
            
            element.textContent = Math.floor(current).toLocaleString();
        }, 16);
    }

    /**
     * Initialize all counters on page
     * @param {string} selector - CSS selector for counter elements
     */
    static initAll(selector = '[data-count]') {
        const counters = document.querySelectorAll(selector);
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.dataset.counted) {
                    const end = parseInt(entry.target.dataset.count);
                    const duration = parseInt(entry.target.dataset.duration) || 2000;
                    
                    AnimatedCounter.count(entry.target, end, duration);
                    entry.target.dataset.counted = 'true';
                }
            });
        }, { threshold: 0.1 });
        
        counters.forEach(counter => observer.observe(counter));
    }
}

/**
 * Loading Skeleton Generator
 * Creates skeleton loading states
 */
class SkeletonLoader {
    /**
     * Create a skeleton element
     * @param {string} type - Type: 'text', 'card', 'table-row'
     * @returns {HTMLElement} Skeleton element
     */
    static create(type = 'text') {
        const skeleton = document.createElement('div');
        skeleton.classList.add('skeleton', `skeleton-${type}`);
        
        if (type === 'card') {
            skeleton.innerHTML = `
                <div class="skeleton-header"></div>
                <div class="skeleton-text"></div>
                <div class="skeleton-text short"></div>
            `;
        } else if (type === 'table-row') {
            skeleton.innerHTML = `
                <div class="skeleton-cell"></div>
                <div class="skeleton-cell"></div>
                <div class="skeleton-cell"></div>
            `;
        }
        
        return skeleton;
    }

    /**
     * Show loading state on element
     * @param {HTMLElement} element - Target element
     */
    static show(element) {
        element.classList.add('loading');
        element.dataset.originalContent = element.innerHTML;
        element.innerHTML = '<div class="skeleton-text"></div>';
    }

    /**
     * Hide loading state
     * @param {HTMLElement} element - Target element
     */
    static hide(element) {
        element.classList.remove('loading');
        if (element.dataset.originalContent) {
            element.innerHTML = element.dataset.originalContent;
            delete element.dataset.originalContent;
        }
    }
}

/**
 * Confirmation Dialog
 * Modern confirmation modals
 */
class ConfirmDialog {
    /**
     * Show confirmation dialog
     * @param {Object} options - Dialog options
     * @returns {Promise<boolean>} User's choice
     */
    static async show(options = {}) {
        const {
            title = 'Konfirmasi',
            message = 'Apakah Anda yakin?',
            confirmText = 'Ya',
            cancelText = 'Batal',
            type = 'warning', // success, warning, danger, info
            icon = 'alert-triangle'
        } = options;

        return new Promise((resolve) => {
            // Create modal overlay
            const overlay = document.createElement('div');
            overlay.className = 'confirm-overlay';
            
            // Create modal
            const modal = document.createElement('div');
            modal.className = `confirm-modal confirm-${type}`;
            modal.innerHTML = `
                <div class="confirm-icon">
                    <i data-lucide="${icon}"></i>
                </div>
                <h3 class="confirm-title">${title}</h3>
                <p class="confirm-message">${message}</p>
                <div class="confirm-actions">
                    <button class="btn btn-secondary confirm-cancel">${cancelText}</button>
                    <button class="btn btn-${type === 'danger' ? 'danger' : 'primary'} confirm-confirm">${confirmText}</button>
                </div>
            `;
            
            overlay.appendChild(modal);
            document.body.appendChild(overlay);
            
            // Initialize icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
            
            // Animate in
            setTimeout(() => {
                overlay.classList.add('show');
                modal.classList.add('show');
            }, 10);
            
            // Handle actions
            const cleanup = (result) => {
                overlay.classList.remove('show');
                modal.classList.remove('show');
                setTimeout(() => overlay.remove(), 300);
                resolve(result);
            };
            
            modal.querySelector('.confirm-cancel').onclick = () => cleanup(false);
            modal.querySelector('.confirm-confirm').onclick = () => cleanup(true);
            overlay.onclick = (e) => {
                if (e.target === overlay) cleanup(false);
            };
        });
    }

    /**
     * Show delete confirmation
     * @param {string} itemName - Name of item to delete
     * @returns {Promise<boolean>}
     */
    static async confirmDelete(itemName = 'item ini') {
        return this.show({
            title: 'Konfirmasi Hapus',
            message: `Apakah Anda yakin ingin menghapus ${itemName}? Tindakan ini tidak dapat dibatalkan.`,
            confirmText: 'Hapus',
            cancelText: 'Batal',
            type: 'danger',
            icon: 'trash-2'
        });
    }
}

/**
 * Search with Debounce
 * Optimized search functionality
 */
class SearchHandler {
    constructor(inputElement, callback, delay = 300) {
        this.input = inputElement;
        this.callback = callback;
        this.delay = delay;
        this.timeout = null;
        
        this.init();
    }

    init() {
        this.input.addEventListener('input', (e) => {
            clearTimeout(this.timeout);
            
            const value = e.target.value.trim();
            
            // Show loading indicator
            this.input.classList.add('searching');
            
            this.timeout = setTimeout(() => {
                this.callback(value);
                this.input.classList.remove('searching');
            }, this.delay);
        });
    }

    /**
     * Clear search
     */
    clear() {
        this.input.value = '';
        this.callback('');
    }
}

// Export utilities
window.AnimatedCounter = AnimatedCounter;
window.SkeletonLoader = SkeletonLoader;
window.ConfirmDialog = ConfirmDialog;
window.SearchHandler = SearchHandler;

// Auto-initialize counters on page load
document.addEventListener('DOMContentLoaded', () => {
    AnimatedCounter.initAll();
});
