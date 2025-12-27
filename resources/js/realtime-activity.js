/**
 * Real-time Activity Feed
 * Automatically updates Recent Activity section with live data
 */

class RealtimeActivityFeed {
    constructor(options = {}) {
        this.container = document.getElementById(options.containerId || 'activity-list-container');
        this.apiUrl = options.apiUrl || '/api/recent-activities';
        this.interval = options.interval || 5000; // 5 seconds
        this.maxItems = options.maxItems || 6;
        this.lastId = null;
        this.pollTimer = null;
        this.isActive = true;
        
        if (this.container) {
            this.init();
        }
    }

    init() {
        // Get initial last ID from existing items
        this.updateLastId();
        
        // Start polling
        this.startPolling();
        
        // Stop polling when page is hidden (tab inactive)
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.stopPolling();
            } else {
                this.startPolling();
            }
        });
        
        // Stop polling on page unload
        window.addEventListener('beforeunload', () => {
            this.stopPolling();
        });
    }

    updateLastId() {
        const items = this.container.querySelectorAll('.activity-item[data-activity-id]');
        if (items.length > 0) {
            const firstItem = items[0];
            this.lastId = parseInt(firstItem.getAttribute('data-activity-id'));
        }
    }

    startPolling() {
        if (this.pollTimer) return; // Already polling
        
        this.isActive = true;
        this.pollTimer = setInterval(() => {
            this.checkForUpdates();
        }, this.interval);
        
        console.log('🔴 Real-time activity feed started');
    }

    stopPolling() {
        if (this.pollTimer) {
            clearInterval(this.pollTimer);
            this.pollTimer = null;
            this.isActive = false;
            console.log('⏸️ Real-time activity feed paused');
        }
    }

    async checkForUpdates() {
        if (!this.isActive) return;

        try {
            const url = new URL(this.apiUrl, window.location.origin);
            url.searchParams.append('limit', this.maxItems);
            if (this.lastId) {
                url.searchParams.append('last_id', this.lastId);
            }

            const response = await fetch(url);
            if (!response.ok) throw new Error('Failed to fetch activities');

            const data = await response.json();
            
            if (data.success && data.has_new) {
                this.addNewActivities(data.activities);
                this.lastId = data.last_id;
            }
        } catch (error) {
            console.error('Error fetching activities:', error);
        }
    }

    addNewActivities(activities) {
        if (!activities || activities.length === 0) return;

        // Remove empty state if exists
        const emptyState = this.container.querySelector('#activity-empty-state');
        if (emptyState) {
            emptyState.remove();
        }

        // Add each new activity with animation
        activities.reverse().forEach(activity => {
            const activityHtml = this.createActivityElement(activity);
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = activityHtml;
            const activityElement = tempDiv.firstElementChild;
            
            // Add to top with animation
            activityElement.style.opacity = '0';
            activityElement.style.transform = 'translateY(-20px)';
            this.container.insertBefore(activityElement, this.container.firstChild);
            
            // Trigger animation
            setTimeout(() => {
                activityElement.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
                activityElement.style.opacity = '1';
                activityElement.style.transform = 'translateY(0)';
            }, 10);

            // Flash effect
            this.flashElement(activityElement);
        });

        // Limit items to maxItems
        const items = this.container.querySelectorAll('.activity-item');
        if (items.length > this.maxItems) {
            for (let i = this.maxItems; i < items.length; i++) {
                items[i].style.transition = 'all 0.3s ease-out';
                items[i].style.opacity = '0';
                items[i].style.transform = 'translateX(20px)';
                setTimeout(() => items[i].remove(), 300);
            }
        }

        // Update Lucide icons for new elements
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        // Show toast notification
        this.showNotification(`${activities.length} new activity added`);
    }

    createActivityElement(borrowing) {
        const borrowDate = new Date(borrowing.borrow_date).toLocaleDateString('en-GB', { 
            day: '2-digit', 
            month: 'short', 
            year: 'numeric' 
        });
        
        const dueDate = borrowing.due_date ? new Date(borrowing.due_date).toLocaleDateString('en-GB', { 
            day: '2-digit', 
            month: 'short'
        }) : '';

        let statusBadge = '';
        if (borrowing.status === 'borrowed') {
            statusBadge = `
                <span class="status-badge" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.625rem 1rem; border-radius: 0.75rem; font-size: 0.8125rem; font-weight: 700; background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(37, 99, 235, 0.15) 100%); color: #2563eb; border: 2px solid rgba(59, 130, 246, 0.3); white-space: nowrap; text-transform: uppercase; letter-spacing: 0.03em; box-shadow: 0 2px 8px rgba(59, 130, 246, 0.2);">
                    <i data-lucide="bookmark-check" style="width: 15px; height: 15px;"></i>
                    <span>Active</span>
                </span>
            `;
        } else if (borrowing.status === 'returned') {
            statusBadge = `
                <span class="status-badge" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.625rem 1rem; border-radius: 0.75rem; font-size: 0.8125rem; font-weight: 700; background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%); color: #059669; border: 2px solid rgba(16, 185, 129, 0.3); white-space: nowrap; text-transform: uppercase; letter-spacing: 0.03em; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);">
                    <i data-lucide="check-circle-2" style="width: 15px; height: 15px;"></i>
                    <span>Returned</span>
                </span>
            `;
        } else if (borrowing.status === 'overdue') {
            statusBadge = `
                <span class="status-badge" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.625rem 1rem; border-radius: 0.75rem; font-size: 0.8125rem; font-weight: 700; background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.15) 100%); color: #dc2626; border: 2px solid rgba(239, 68, 68, 0.3); white-space: nowrap; text-transform: uppercase; letter-spacing: 0.03em; box-shadow: 0 2px 8px rgba(239, 68, 68, 0.2);">
                    <i data-lucide="alert-triangle" style="width: 15px; height: 15px;"></i>
                    <span>Overdue</span>
                </span>
            `;
        }

        const dueBadge = (borrowing.status === 'borrowed' || borrowing.status === 'overdue') && dueDate ? `
            <span style="display: inline-flex; align-items: center; gap: 0.375rem; padding: 0.25rem 0.625rem; 
                ${borrowing.status === 'overdue' ? 'background: rgba(239, 68, 68, 0.1); color: #dc2626;' : 'background: rgba(245, 158, 11, 0.1); color: #d97706;'}
                border-radius: 0.375rem; white-space: nowrap; font-weight: 500;">
                <i data-lucide="timer" style="width: 13px; height: 13px; flex-shrink: 0;"></i>
                <span>Due ${dueDate}</span>
            </span>
        ` : '';

        return `
            <div class="activity-item" 
                 data-activity-id="${borrowing.id}"
                 style="background: var(--bg-secondary); border: 1px solid var(--glass-border); border-radius: 0.875rem; padding: 1rem 1.25rem; display: grid; grid-template-columns: 1fr auto; gap: 1rem; align-items: center; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04); overflow: hidden; position: relative;">
                
                <div class="activity-content" style="min-width: 0; overflow: hidden;">
                    <div class="activity-title" style="font-size: 0.9375rem; font-weight: 600; color: var(--text-primary); margin-bottom: 0.5rem; line-height: 1.4; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        ${this.escapeHtml(borrowing.book.title)}
                    </div>
                    <div class="activity-meta" style="display: flex; align-items: center; gap: 0.75rem; font-size: 0.8125rem; color: var(--text-muted); flex-wrap: wrap;">
                        <span style="display: inline-flex; align-items: center; gap: 0.375rem; padding: 0.25rem 0.625rem; background: rgba(26, 77, 122, 0.08); border-radius: 0.375rem;">
                            <i data-lucide="user" style="width: 13px; height: 13px; flex-shrink: 0;"></i>
                            <span style="font-weight: 500; max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${this.escapeHtml(borrowing.member.name)}</span>
                        </span>
                        <span style="display: inline-flex; align-items: center; gap: 0.375rem; padding: 0.25rem 0.625rem; background: rgba(26, 77, 122, 0.08); border-radius: 0.375rem; white-space: nowrap;">
                            <i data-lucide="calendar-days" style="width: 13px; height: 13px; flex-shrink: 0;"></i>
                            <span>${borrowDate}</span>
                        </span>
                        ${dueBadge}
                    </div>
                </div>
                
                <div class="activity-status" style="display: flex; align-items: center; flex-shrink: 0;">
                    ${statusBadge}
                </div>
            </div>
        `;
    }

    flashElement(element) {
        element.style.backgroundColor = 'rgba(59, 130, 246, 0.1)';
        setTimeout(() => {
            element.style.transition = 'background-color 1s ease-out';
            element.style.backgroundColor = '';
        }, 100);
    }

    showNotification(message) {
        // Check if toast system exists
        if (typeof window.showToast === 'function') {
            window.showToast(message, 'info');
        }
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    destroy() {
        this.stopPolling();
        console.log('🛑 Real-time activity feed destroyed');
    }
}

// Auto-initialize on dashboard page
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('activity-list-container')) {
        window.realtimeActivityFeed = new RealtimeActivityFeed({
            containerId: 'activity-list-container',
            apiUrl: '/api/recent-activities',
            interval: 5000, // Check every 5 seconds
            maxItems: 6
        });
    }
});
