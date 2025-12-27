/**
 * Dark Mode Toggle System
 * Provides smooth theme switching between light and dark modes
 */

class DarkModeToggle {
    constructor() {
        this.currentTheme = localStorage.getItem('theme') || 'light';
        this.init();
    }

    init() {
        // Theme is already applied by inline script in <head>
        // Just sync our state with current theme
        const currentAttr = document.documentElement.getAttribute('data-theme');
        this.currentTheme = currentAttr === 'dark' ? 'dark' : 'light';
        
        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('theme')) {
                this.applyTheme(e.matches ? 'dark' : 'light', true);
            }
        });
        
        // Update button when DOM is ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.updateToggleButton());
        } else {
            this.updateToggleButton();
        }
    }

    /**
     * Toggle between light and dark themes
     */
    toggle() {
        this.currentTheme = this.currentTheme === 'dark' ? 'light' : 'dark';
        this.applyTheme(this.currentTheme, true);
        localStorage.setItem('theme', this.currentTheme);
    }

    /**
     * Apply theme to document
     * @param {string} theme - 'light' or 'dark'
     * @param {boolean} animate - Whether to animate the transition
     */
    applyTheme(theme, animate = true) {
        const root = document.documentElement;
        
        if (animate) {
            root.classList.add('theme-transition');
        }
        
        if (theme === 'dark') {
            root.setAttribute('data-theme', 'dark');
        } else {
            root.removeAttribute('data-theme');
        }
        
        this.currentTheme = theme;
        
        // Remove transition class after animation
        if (animate) {
            setTimeout(() => {
                root.classList.remove('theme-transition');
            }, 300);
        }
        
        // Update toggle button icon if it exists
        this.updateToggleButton();
    }

    /**
     * Update toggle button icon and text
     */
    updateToggleButton() {
        const button = document.getElementById('dark-mode-toggle');
        if (!button) return;
        
        const icon = button.querySelector('i');
        const text = button.querySelector('span');
        
        if (this.currentTheme === 'dark') {
            if (icon) icon.setAttribute('data-lucide', 'sun');
            if (text) text.textContent = 'Mode Terang';
        } else {
            if (icon) icon.setAttribute('data-lucide', 'moon');
            if (text) text.textContent = 'Mode Gelap';
        }
        
        // Re-initialize icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    /**
     * Get current theme
     * @returns {string} Current theme
     */
    getTheme() {
        return this.currentTheme;
    }

    /**
     * Set specific theme
     * @param {string} theme - 'light' or 'dark'
     */
    setTheme(theme) {
        this.applyTheme(theme, true);
        localStorage.setItem('theme', theme);
    }
}

// Create global instance
window.darkMode = new DarkModeToggle();

console.log('Dark mode initialized:', window.darkMode.getTheme());

// Export for module usage
export default DarkModeToggle;
