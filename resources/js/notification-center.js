/**
 * Notification Center
 * Modern notification system with real-time updates
 */

class NotificationCenter {
    constructor(options = {}) {
        this.container = null;
        this.notifications = [];
        this.unreadCount = 0;
        this.isOpen = false;
        this.onNotificationClick = options.onNotificationClick || (() => {});
        this.init();
    }

    init() {
        this.createContainer();
        this.attachEventListeners();
        this.loadNotifications();
    }

    createContainer() {
        const html = `
            <div id="notification-center" class="notification-center">
                <div class="notification-header">
                    <div>
                        <h3 class="notification-title">Notifications</h3>
                        ${this.unreadCount > 0 ? `<span class="notification-badge">${this.unreadCount}</span>` : ''}
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <button class="btn btn-sm btn-secondary" onclick="window.notificationCenter.markAllAsRead()">
                            <i data-lucide="check-circle" style="width: 14px; height: 14px;"></i>
                        </button>
                        <button class="btn btn-sm btn-secondary" onclick="window.notificationCenter.close()">
                            <i data-lucide="x" style="width: 14px; height: 14px;"></i>
                        </button>
                    </div>
                </div>
                <div class="notification-list" id="notification-list">
                    ${this.renderNotifications()}
                </div>
            </div>
        `;

        const existingContainer = document.getElementById('notification-center');
        if (existingContainer) {
            existingContainer.remove();
        }

        document.body.insertAdjacentHTML('beforeend', html);
        this.container = document.getElementById('notification-center');
        
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    renderNotifications() {
        if (this.notifications.length === 0) {
            return `
                <div class="activity-empty">
                    <i data-lucide="bell-off" style="width: 48px; height: 48px;"></i>
                    <p>No notifications yet</p>
                </div>
            `;
        }

        return this.notifications.map(notif => this.renderNotification(notif)).join('');
    }

    renderNotification(notif) {
        const iconTypes = {
            success: 'check-circle',
            warning: 'alert-triangle',
            error: 'alert-circle',
            info: 'info'
        };

        return `
            <div class="notification-item ${notif.read ? '' : 'unread'}" 
                 data-notif-id="${notif.id}"
                 onclick="window.notificationCenter.handleNotificationClick('${notif.id}')">
                <div class="notification-content">
                    <div class="notification-icon ${notif.type}">
                        <i data-lucide="${iconTypes[notif.type] || 'bell'}"></i>
                    </div>
                    <div class="notification-text">
                        <h4>${notif.title}</h4>
                        <p>${notif.message}</p>
                        <span class="notification-time">${this.formatTime(notif.timestamp)}</span>
                    </div>
                </div>
            </div>
        `;
    }

    attachEventListeners() {
        // Click outside to close
        document.addEventListener('click', (e) => {
            if (this.isOpen && this.container && !this.container.contains(e.target)) {
                const bellIcon = document.querySelector('[data-notification-toggle]');
                if (!bellIcon || !bellIcon.contains(e.target)) {
                    this.close();
                }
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
        if (!this.container) {
            this.createContainer();
        }
        this.container.classList.add('show');
        this.isOpen = true;
    }

    close() {
        if (this.container) {
            this.container.classList.remove('show');
        }
        this.isOpen = false;
    }

    addNotification(notification) {
        const newNotif = {
            id: Date.now().toString(),
            title: notification.title,
            message: notification.message,
            type: notification.type || 'info',
            timestamp: notification.timestamp || new Date().toISOString(),
            read: false,
            ...notification
        };

        this.notifications.unshift(newNotif);
        if (!newNotif.read) {
            this.unreadCount++;
        }

        this.updateNotificationList();
        this.updateBadge();

        // Show toast for new notifications
        if (window.toast && notification.showToast !== false) {
            window.toast[notification.type](notification.message);
        }

        return newNotif.id;
    }

    markAsRead(notifId) {
        const notif = this.notifications.find(n => n.id === notifId);
        if (notif && !notif.read) {
            // Update locally first for instant feedback
            notif.read = true;
            this.unreadCount = Math.max(0, this.unreadCount - 1);
            this.updateNotificationList();
            this.updateBadge();
            
            // Update on server
            fetch(`/api/notifications/${notifId}/mark-read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            })
            .then(response => response.json())
            .then(data => {
                this.unreadCount = data.unreadCount || 0;
                this.updateBadge();
            })
            .catch(error => {
                console.error('Failed to mark notification as read:', error);
            });
        }
    }

    markAllAsRead() {
        // Update locally first
        this.notifications.forEach(notif => {
            notif.read = true;
        });
        this.unreadCount = 0;
        this.updateNotificationList();
        this.updateBadge();
        
        // Update on server
        fetch('/api/notifications/mark-all-read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        })
        .catch(error => {
            console.error('Failed to mark all notifications as read:', error);
        });
    }

    handleNotificationClick(notifId) {
        this.markAsRead(notifId);
        const notif = this.notifications.find(n => n.id === notifId);
        if (notif) {
            this.onNotificationClick(notif);
        }
    }

    updateNotificationList() {
        const listContainer = document.getElementById('notification-list');
        if (listContainer) {
            listContainer.innerHTML = this.renderNotifications();
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }
        this.createContainer(); // Rebuild to update header badge
    }

    updateBadge() {
        const badge = document.querySelector('[data-notification-badge]');
        if (badge) {
            badge.textContent = this.unreadCount;
            badge.style.display = this.unreadCount > 0 ? 'flex' : 'none';
        }
    }

    loadNotifications() {
        // Load from API
        fetch('/api/notifications')
            .then(response => response.json())
            .then(data => {
                this.notifications = data.notifications || [];
                this.unreadCount = data.unreadCount || 0;
                this.updateNotificationList();
                this.updateBadge();
            })
            .catch(error => {
                console.error('Failed to load notifications:', error);
                // Fallback to localStorage
                const stored = localStorage.getItem('notifications');
                if (stored) {
                    try {
                        const data = JSON.parse(stored);
                        this.notifications = data.notifications || [];
                        this.unreadCount = this.notifications.filter(n => !n.read).length;
                        this.updateBadge();
                    } catch (e) {
                        console.error('Failed to parse stored notifications:', e);
                    }
                }
            });

        // Poll for new notifications every 10 seconds
        setInterval(() => {
            this.pollNotifications();
        }, 10000);
    }

    pollNotifications() {
        fetch('/api/notifications')
            .then(response => response.json())
            .then(data => {
                const oldCount = this.notifications.length;
                this.notifications = data.notifications || [];
                this.unreadCount = data.unreadCount || 0;
                
                // If new notifications arrived, show toast
                if (this.notifications.length > oldCount) {
                    const newNotifications = this.notifications.slice(0, this.notifications.length - oldCount);
                    newNotifications.forEach(notif => {
                        if (window.toast && !notif.read) {
                            window.toast[notif.type](notif.message);
                        }
                    });
                }
                
                this.updateNotificationList();
                this.updateBadge();
            })
            .catch(error => {
                console.error('Failed to poll notifications:', error);
            });
    }

    formatTime(timestamp) {
        const date = new Date(timestamp);
        const now = new Date();
        const diff = now - date;
        const minutes = Math.floor(diff / 60000);
        const hours = Math.floor(diff / 3600000);
        const days = Math.floor(diff / 86400000);

        if (minutes < 1) return 'Just now';
        if (minutes < 60) return `${minutes}m ago`;
        if (hours < 24) return `${hours}h ago`;
        if (days < 7) return `${days}d ago`;
        return date.toLocaleDateString();
    }
}

// Initialize global notification center
window.notificationCenter = new NotificationCenter();

// Export for use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = NotificationCenter;
}
