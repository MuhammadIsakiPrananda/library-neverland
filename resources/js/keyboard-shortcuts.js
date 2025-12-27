/**
 * Keyboard Shortcuts System
 * Power-user keyboard shortcuts for common actions
 */

class KeyboardShortcuts {
    constructor() {
        this.shortcuts = new Map();
        this.modalOpen = false;
        this.init();
    }

    init() {
        this.registerDefaultShortcuts();
        this.attachEventListeners();
        this.createHelpModal();
    }

    registerDefaultShortcuts() {
        // Global shortcuts
        this.register('ctrl+k,cmd+k', 'Global Search', () => {
            const searchInput = document.querySelector('input[type="search"], input[placeholder*="Cari"]');
            if (searchInput) {
                searchInput.focus();
                searchInput.select();
            }
        });

        this.register('ctrl+n,cmd+n', 'New Book', () => {
            if (!this.isInputFocused()) {
                window.location.href = '/books/create';
            }
        });

        this.register('ctrl+m,cmd+m', 'New Member', () => {
            if (!this.isInputFocused()) {
                window.location.href = '/members/create';
            }
        });

        this.register('ctrl+b,cmd+b', 'New Borrowing', () => {
            if (!this.isInputFocused()) {
                window.location.href = '/borrowings/create';
            }
        });

        this.register('/', 'Focus Search', () => {
            if (!this.isInputFocused()) {
                const searchInput = document.querySelector('input[type="search"], input[placeholder*="Cari"]');
                if (searchInput) {
                    searchInput.focus();
                }
            }
        }, { preventDefault: true });

        this.register('?', 'Show Shortcuts', () => {
            if (!this.isInputFocused()) {
                this.showHelp();
            }
        });

        this.register('esc', 'Close Modal/Search', () => {
            // Close modals
            const modals = document.querySelectorAll('.confirm-overlay, #shortcuts-modal');
            modals.forEach(modal => {
                if (modal.classList.contains('show')) {
                    modal.classList.remove('show');
                    setTimeout(() => modal.remove(), 300);
                }
            });

            // Blur search
            if (document.activeElement.tagName === 'INPUT') {
                document.activeElement.blur();
            }
        });

        this.register('ctrl+d,cmd+d', 'Toggle Dark Mode', () => {
            if (!this.isInputFocused() && window.darkMode) {
                window.darkMode.toggle();
            }
        }, { preventDefault: true });

        this.register('g d', 'Go to Dashboard', () => {
            if (!this.isInputFocused()) {
                window.location.href = '/';
            }
        });

        this.register('g b', 'Go to Books', () => {
            if (!this.isInputFocused()) {
                window.location.href = '/books';
            }
        });

        this.register('g m', 'Go to Members', () => {
            if (!this.isInputFocused()) {
                window.location.href = '/members';
            }
        });

        this.register('g l', 'Go to Borrowings', () => {
            if (!this.isInputFocused()) {
                window.location.href = '/borrowings';
            }
        });
    }

    register(keys, description, callback, options = {}) {
        const keyArray = keys.split(',').map(k => k.trim());
        
        keyArray.forEach(key => {
            this.shortcuts.set(key, {
                description,
                callback,
                preventDefault: options.preventDefault || false
            });
        });
    }

    attachEventListeners() {
        let keySequence = [];
        let sequenceTimeout;

        document.addEventListener('keydown', (e) => {
            // Build key combination string
            const key = e.key.toLowerCase();
            const modifiers = [];
            
            if (e.ctrlKey) modifiers.push('ctrl');
            if (e.metaKey) modifiers.push('cmd');
            if (e.altKey) modifiers.push('alt');
            if (e.shiftKey && key.length > 1) modifiers.push('shift');
            
            const keyString = modifiers.length > 0 
                ? `${modifiers.join('+')}+${key}`
                : key;

            // Handle key sequences (like 'g d')
            keySequence.push(key);
            clearTimeout(sequenceTimeout);
            
            sequenceTimeout = setTimeout(() => {
                keySequence = [];
            }, 1000);

            const sequence = keySequence.join(' ');

            // Check for matching shortcut
            const shortcut = this.shortcuts.get(keyString) || this.shortcuts.get(sequence);
            
            if (shortcut) {
                if (shortcut.preventDefault) {
                    e.preventDefault();
                }
                
                shortcut.callback(e);
                keySequence = [];
                
                // Visual feedback
                this.showFeedback(shortcut.description);
            }
        });
    }

    showFeedback(text) {
        // Remove existing feedback
        const existing = document.getElementById('shortcut-feedback');
        if (existing) existing.remove();

        // Create feedback element
        const feedback = document.createElement('div');
        feedback.id = 'shortcut-feedback';
        feedback.className = 'shortcut-feedback';
        feedback.textContent = text;
        
        document.body.appendChild(feedback);
        
        setTimeout(() => feedback.classList.add('show'), 10);
        
        setTimeout(() => {
            feedback.classList.remove('show');
            setTimeout(() => feedback.remove(), 300);
        }, 2000);
    }

    createHelpModal() {
        const modal = document.createElement('div');
        modal.id = 'shortcuts-modal';
        modal.className = 'confirm-overlay';
        
        const shortcuts = Array.from(this.shortcuts.entries());
        const groupedShortcuts = this.groupShortcuts(shortcuts);
        
        let html = `
            <div class="confirm-modal" style="max-width: 600px;">
                <div class="confirm-title">
                    <i data-lucide="keyboard" style="width: 24px; height: 24px; display: inline; vertical-align: middle;"></i>
                    Keyboard Shortcuts
                </div>
                <div class="shortcuts-content">
        `;
        
        Object.entries(groupedShortcuts).forEach(([category, items]) => {
            html += `<div class="shortcuts-category">`;
            html += `<h4>${category}</h4>`;
            html += `<div class="shortcuts-list">`;
            
            items.forEach(([key, data]) => {
                const keys = key.split('+').map(k => 
                    `<kbd>${k.charAt(0).toUpperCase() + k.slice(1)}</kbd>`
                ).join(' + ');
                
                html += `
                    <div class="shortcut-item">
                        <div class="shortcut-keys">${keys}</div>
                        <div class="shortcut-desc">${data.description}</div>
                    </div>
                `;
            });
            
            html += `</div></div>`;
        });
        
        html += `
                </div>
                <div class="confirm-actions">
                    <button class="btn btn-secondary" onclick="this.closest('#shortcuts-modal').classList.remove('show'); setTimeout(() => this.closest('#shortcuts-modal').remove(), 300);">
                        Close
                    </button>
                </div>
            </div>
        `;
        
        modal.innerHTML = html;
        this.modalElement = modal;
    }

    groupShortcuts(shortcuts) {
        const groups = {
            'Navigation': [],
            'Actions': [],
            'Search': [],
            'System': []
        };
        
        shortcuts.forEach(([key, data]) => {
            if (key.startsWith('g ')) {
                groups['Navigation'].push([key, data]);
            } else if (key.includes('ctrl+n') || key.includes('ctrl+m') || key.includes('ctrl+b')) {
                groups['Actions'].push([key, data]);
            } else if (key.includes('k') || key === '/') {
                groups['Search'].push([key, data]);
            } else {
                groups['System'].push([key, data]);
            }
        });
        
        // Remove empty groups
        Object.keys(groups).forEach(key => {
            if (groups[key].length === 0) delete groups[key];
        });
        
        return groups;
    }

    showHelp() {
        if (this.modalOpen) return;
        
        // Recreate modal with latest shortcuts
        this.createHelpModal();
        
        document.body.appendChild(this.modalElement);
        
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
        
        setTimeout(() => {
            this.modalElement.classList.add('show');
            this.modalOpen = true;
        }, 10);
        
        // Close on click outside
        this.modalElement.addEventListener('click', (e) => {
            if (e.target === this.modalElement) {
                this.hideHelp();
            }
        });
    }

    hideHelp() {
        if (!this.modalElement) return;
        
        this.modalElement.classList.remove('show');
        this.modalOpen = false;
        
        setTimeout(() => {
            if (this.modalElement.parentNode) {
                this.modalElement.remove();
            }
        }, 300);
    }

    isInputFocused() {
        const activeElement = document.activeElement;
        return activeElement.tagName === 'INPUT' || 
               activeElement.tagName === 'TEXTAREA' ||
               activeElement.contentEditable === 'true';
    }

    unregister(keys) {
        const keyArray = keys.split(',').map(k => k.trim());
        keyArray.forEach(key => this.shortcuts.delete(key));
    }

    clear() {
        this.shortcuts.clear();
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    window.shortcuts = new KeyboardShortcuts();
});

// Export
window.KeyboardShortcuts = KeyboardShortcuts;

if (typeof module !== 'undefined' && module.exports) {
    module.exports = KeyboardShortcuts;
}
