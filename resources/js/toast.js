/**
 * Modern Toast Notification System
 * Provides beautiful, animated toast notifications for user feedback
 */

class ToastNotification {
    constructor() {
        this.container = null;
        this.init();
    }

    init() {
        // Create toast container if it doesn't exist
        if (!document.getElementById('toast-container')) {
            this.container = document.createElement('div');
            this.container.id = 'toast-container';
            this.container.className = 'toast-container';
            document.body.appendChild(this.container);
        } else {
            this.container = document.getElementById('toast-container');
        }
    }

    /**
     * Show a toast notification
     * @param {string} message - Toast message
     * @param {string} type - Toast type: success, error, warning, info
     * @param {number} duration - Duration in milliseconds (default: 4000)
     */
    show(message, type = 'info', duration = 4000) {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        const icons = {
            success: 'check-circle',
            error: 'x-circle',
            warning: 'alert-triangle',
            info: 'info'
        };

        toast.innerHTML = `
            <div class="toast-icon">
                <i data-lucide="${icons[type]}"></i>
            </div>
            <div class="toast-content">
                <p class="toast-message">${message}</p>
            </div>
            <button class="toast-close" onclick="this.parentElement.remove()">
                <i data-lucide="x"></i>
            </button>
        `;

        this.container.appendChild(toast);
        
        // Initialize Lucide icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        // Trigger animation
        setTimeout(() => toast.classList.add('show'), 10);

        // Auto remove
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, duration);

        return toast;
    }

    success(message, duration = 4000) {
        return this.show(message, 'success', duration);
    }

    error(message, duration = 5000) {
        return this.show(message, 'error', duration);
    }

    warning(message, duration = 4500) {
        return this.show(message, 'warning', duration);
    }

    info(message, duration = 4000) {
        return this.show(message, 'info', duration);
    }

    /**
     * Show a loading toast that can be updated
     * @param {string} message - Initial message
     * @returns {Object} - Toast element with update method
     */
    loading(message) {
        const toast = document.createElement('div');
        toast.className = 'toast toast-loading';
        
        toast.innerHTML = `
            <div class="toast-icon">
                <div class="spinner"></div>
            </div>
            <div class="toast-content">
                <p class="toast-message">${message}</p>
            </div>
        `;

        this.container.appendChild(toast);
        setTimeout(() => toast.classList.add('show'), 10);

        return {
            element: toast,
            update: (newMessage) => {
                toast.querySelector('.toast-message').textContent = newMessage;
            },
            success: (successMessage) => {
                toast.classList.remove('toast-loading');
                toast.classList.add('toast-success');
                toast.querySelector('.toast-icon').innerHTML = '<i data-lucide="check-circle"></i>';
                toast.querySelector('.toast-message').textContent = successMessage;
                if (typeof lucide !== 'undefined') lucide.createIcons();
                setTimeout(() => {
                    toast.classList.remove('show');
                    setTimeout(() => toast.remove(), 300);
                }, 3000);
            },
            error: (errorMessage) => {
                toast.classList.remove('toast-loading');
                toast.classList.add('toast-error');
                toast.querySelector('.toast-icon').innerHTML = '<i data-lucide="x-circle"></i>';
                toast.querySelector('.toast-message').textContent = errorMessage;
                if (typeof lucide !== 'undefined') lucide.createIcons();
                setTimeout(() => {
                    toast.classList.remove('show');
                    setTimeout(() => toast.remove(), 300);
                }, 4000);
            },
            remove: () => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }
        };
    }
}

// Create global instance
window.toast = new ToastNotification();

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = ToastNotification;
}
