/**
 * Floating Action Button (FAB) Menu
 * Material Design style expandable FAB
 */

class FloatingActionButton {
    constructor(options = {}) {
        this.isOpen = false;
        this.actions = options.actions || [];
        this.position = options.position || 'bottom-right';
        this.hideOnScroll = options.hideOnScroll !== false;
        this.lastScrollTop = 0;
        
        this.init();
    }

    init() {
        this.createFAB();
        
        if (this.hideOnScroll) {
            this.initScrollBehavior();
        }
    }

    createFAB() {
        // Remove existing FAB if any
        const existing = document.getElementById('fab-container');
        if (existing) existing.remove();

        // Create FAB container
        const container = document.createElement('div');
        container.id = 'fab-container';
        container.className = `fab-container fab-${this.position}`;

        // Create main FAB button
        const mainButton = document.createElement('button');
        mainButton.className = 'fab-main';
        mainButton.innerHTML = `
            <i data-lucide="plus"></i>
        `;
        mainButton.addEventListener('click', () => this.toggle());

        // Create action buttons
        const actionsContainer = document.createElement('div');
        actionsContainer.className = 'fab-actions';

        this.actions.forEach((action, index) => {
            const actionBtn = document.createElement('button');
            actionBtn.className = 'fab-action';
            actionBtn.style.transitionDelay = `${index * 50}ms`;
            actionBtn.innerHTML = `
                <i data-lucide="${action.icon}"></i>
            `;
            
            // Tooltip
            const tooltip = document.createElement('span');
            tooltip.className = 'fab-tooltip';
            tooltip.textContent = action.label;
            actionBtn.appendChild(tooltip);
            
            // Click handler
            actionBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.close();
                if (action.onClick) action.onClick();
            });
            
            actionsContainer.appendChild(actionBtn);
        });

        container.appendChild(actionsContainer);
        container.appendChild(mainButton);
        document.body.appendChild(container);

        // Initialize icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        // Click outside to close
        document.addEventListener('click', (e) => {
            if (!container.contains(e.target) && this.isOpen) {
                this.close();
            }
        });
    }

    toggle() {
        if (this.isOpen) {
            this.close();
        } else {
            this.open();
        }
    }

    open() {
        const container = document.getElementById('fab-container');
        if (!container) return;

        container.classList.add('fab-open');
        this.isOpen = true;

        // Rotate main button icon
        const mainBtn = container.querySelector('.fab-main i');
        if (mainBtn) {
            mainBtn.setAttribute('data-lucide', 'x');
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }
    }

    close() {
        const container = document.getElementById('fab-container');
        if (!container) return;

        container.classList.remove('fab-open');
        this.isOpen = false;

        // Reset main button icon
        const mainBtn = container.querySelector('.fab-main i');
        if (mainBtn) {
            mainBtn.setAttribute('data-lucide', 'plus');
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }
    }

    initScrollBehavior() {
        let scrollTimeout;
        
        window.addEventListener('scroll', () => {
            const container = document.getElementById('fab-container');
            if (!container) return;

            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            // Hide on scroll down, show on scroll up
            if (scrollTop > this.lastScrollTop && scrollTop > 100) {
                container.classList.add('fab-hidden');
                if (this.isOpen) this.close();
            } else {
                container.classList.remove('fab-hidden');
            }

            this.lastScrollTop = scrollTop;

            // Clear existing timeout
            clearTimeout(scrollTimeout);

            // Show FAB after scroll stops
            scrollTimeout = setTimeout(() => {
                container.classList.remove('fab-hidden');
            }, 150);
        });
    }

    updateActions(newActions) {
        this.actions = newActions;
        this.createFAB();
    }

    show() {
        const container = document.getElementById('fab-container');
        if (container) {
            container.classList.remove('fab-hidden');
        }
    }

    hide() {
        const container = document.getElementById('fab-container');
        if (container) {
            container.classList.add('fab-hidden');
            if (this.isOpen) this.close();
        }
    }

    destroy() {
        const container = document.getElementById('fab-container');
        if (container) {
            container.remove();
        }
        this.isOpen = false;
    }
}

// Create default FAB actions
const defaultActions = [
    {
        icon: 'book-plus',
        label: 'Tambah Buku',
        onClick: () => {
            window.location.href = '/books/create';
        }
    },
    {
        icon: 'user-plus',
        label: 'Tambah Anggota',
        onClick: () => {
            window.location.href = '/members/create';
        }
    },
    {
        icon: 'book-copy',
        label: 'Pinjam Buku',
        onClick: () => {
            window.location.href = '/borrowings/create';
        }
    },
    {
        icon: 'search',
        label: 'Pencarian',
        onClick: () => {
            const searchInput = document.querySelector('input[type="search"], input[placeholder*="Cari"]');
            if (searchInput) {
                searchInput.focus();
            }
        }
    }
];

// Initialize FAB on page load (only on dashboard and index pages)
document.addEventListener('DOMContentLoaded', () => {
    const isDashboard = window.location.pathname === '/' || window.location .pathname.includes('dashboard');
    const isIndexPage = window.location.pathname.includes('index') || 
                        window.location.pathname.match(/\/(books|members|borrowings)$/);
    
    if (isDashboard || isIndexPage) {
        window.fab = new FloatingActionButton({
            actions: defaultActions,
            position: 'bottom-right',
            hideOnScroll: true
        });
    }
});

// Export
window.FloatingActionButton = FloatingActionButton;

if (typeof module !== 'undefined' && module.exports) {
    module.exports = FloatingActionButton;
}
