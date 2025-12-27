/**
 * Activity Feed / Timeline
 * Display real-time library activities
 */

class ActivityFeed {
    constructor(options = {}) {
        this.container = options.container;
        this.apiUrl = options.apiUrl || '/api/activities';
        this.limit = options.limit || 10;
        this.autoRefresh = options.autoRefresh || false;
        this.refreshInterval = options.refreshInterval || 30000; // 30 seconds
        this.activities = [];
        this.refreshTimer = null;
        
        if (this.container) {
            this.init();
        }
    }

    async init() {
        await this.load();
        
        if (this.autoRefresh) {
            this.startAutoRefresh();
        }
    }

    async load() {
        try {
            const response = await fetch(`${this.apiUrl}?limit=${this.limit}`);
            const data = await response.json();
            
            this.activities = data.activities || data || [];
            this.render();
        } catch (error) {
            console.error('Failed to load activities:', error);
            this.showError();
        }
    }

    render() {
        if (!this.container) return;

        if (this.activities.length === 0) {
            this.showEmpty();
            return;
        }

        // Group by date
        const grouped = this.groupByDate(this.activities);
        
        let html = '<div class="activity-feed">';
        
        Object.entries(grouped).forEach(([date, items]) => {
            html += `<div class="activity-date-group">`;
            html += `<div class="activity-date-label">${date}</div>`;
            html += `<div class="activity-timeline">`;
            
            items.forEach((activity, index) => {
                html += this.renderActivity(activity, index === items.length - 1);
            });
            
            html += `</div></div>`;
        });
        
        html += '</div>';
        
        this.container.innerHTML = html;
        
        // Initialize icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    renderActivity(activity, isLast = false) {
        const {
            type,
            user,
            book,
            member,
            title,
            description,
            timestamp,
            icon = 'activity',
            color = 'blue'
        } = activity;

        const time = this.formatTime(timestamp);
        const colorClass = `activity-${color}`;

        return `
            <div class="activity-item ${isLast ? 'activity-last' : ''}">
                <div class="activity-icon ${colorClass}">
                    <i data-lucide="${icon}"></i>
                </div>
                <div class="activity-content">
                    <div class="activity-title">${title || this.getTitle(activity)}</div>
                    <div class="activity-description">${description || this.getDescription(activity)}</div>
                    <div class="activity-time">
                        <i data-lucide="clock" style="width: 12px; height: 12px;"></i>
                        ${time}
                    </div>
                </div>
            </div>
        `;
    }

    getTitle(activity) {
        const { type, user, book, member } = activity;
        
        const titles = {
            'borrowing_created': `📖 ${user} meminjam buku`,
            'borrowing_returned': `✅ ${user} mengembalikan buku`,
            'book_added': `➕ Buku baru ditambahkan`,
            'member_added': `👤 Anggota baru bergabung`,
            'borrowing_overdue': `⚠️ Peminjaman terlambat`,
            'book_rated': `⭐ ${user} memberi rating`
        };
        
        return titles[type] || 'Aktivitas baru';
    }

    getDescription(activity) {
        const { type, book, member, rating } = activity;
        
        if (book) {
            return `<strong>${book.title}</strong>${book.author ? ` oleh ${book.author}` : ''}`;
        }
        
        if (member) {
            return `<strong>${member.name}</strong>${member.email ? ` (${member.email})` : ''}`;
        }
        
        if (rating) {
            return `${'⭐'.repeat(rating.stars)} - ${rating.review || 'Tanpa review'}`;
        }
        
        return '';
    }

    formatTime(timestamp) {
        const date = new Date(timestamp);
        const now = new Date();
        const diff = now - date;
        
        const minutes = Math.floor(diff / 60000);
        const hours = Math.floor(diff / 3600000);
        const days = Math.floor(diff / 86400000);
        
        if (minutes < 1) return 'Baru saja';
        if (minutes < 60) return `${minutes} menit yang lalu`;
        if (hours < 24) return `${hours} jam yang lalu`;
        if (days < 7) return `${days} hari yang lalu`;
        
        return date.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'short',
            year: 'numeric'
        });
    }

    groupByDate(activities) {
        const groups = {};
        const now = new Date();
        
        activities.forEach(activity => {
            const date = new Date(activity.timestamp);
            const diffDays = Math.floor((now - date) / 86400000);
            
            let label;
            if (diffDays === 0) {
                label = 'Hari Ini';
            } else if (diffDays === 1) {
                label = 'Kemarin';
            } else if (diffDays < 7) {
                label = 'Minggu Ini';
            } else {
                label = date.toLocaleDateString('id-ID', {
                    month: 'long',
                    year: 'numeric'
                });
            }
            
            if (!groups[label]) {
                groups[label] = [];
            }
            groups[label].push(activity);
        });
        
        return groups;
    }

    showEmpty() {
        if (!this.container) return;
        
        this.container.innerHTML = `
            <div class="activity-empty">
                <i data-lucide="inbox" style="width: 64px; height: 64px; opacity: 0.3;"></i>
                <p>Belum ada aktivitas</p>
            </div>
        `;
        
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    showError() {
        if (!this.container) return;
        
        this.container.innerHTML = `
            <div class="activity-error">
                <i data-lucide="alert-circle" style="width: 48px; height: 48px; color: #ef4444;"></i>
                <p>Gagal memuat aktivitas</p>
                <button class="btn btn-sm btn-secondary" onclick="window.activityFeed.load()">
                    Coba Lagi
                </button>
            </div>
        `;
        
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    startAutoRefresh() {
        this.refreshTimer = setInterval(() => {
            this.load();
        }, this.refreshInterval);
    }

    stopAutoRefresh() {
        if (this.refreshTimer) {
            clearInterval(this.refreshTimer);
            this.refreshTimer = null;
        }
    }

    async refresh() {
        await this.load();
        window.toast.success('Aktivitas diperbarui');
    }

    destroy() {
        this.stopAutoRefresh();
        if (this.container) {
            this.container.innerHTML = '';
        }
    }

    /**  
     * Add new activity (for real-time updates)
     */
    addActivity(activity) {
        this.activities.unshift(activity);
        if (this.activities.length > this.limit) {
            this.activities.pop();
        }
        this.render();
    }

    /**
     * Generate mock activities for testing
     */
    static generateMockActivities(count = 10) {
        const types = ['borrowing_created', 'borrowing_returned', 'book_added', 'member_added'];
        const users = ['John Doe', 'Jane Smith', 'Bob Johnson', 'Alice Williams'];
        const books = [
            { title: 'Clean Code', author: 'Robert C. Martin' },
            { title: 'The Pragmatic Programmer', author: 'Andrew Hunt' },
            { title: 'Design Patterns', author: 'Gang of Four' }
        ];
        
        const activities = [];
        const now = Date.now();
        
        for (let i = 0; i < count; i++) {
            const type = types[Math.floor(Math.random() * types.length)];
            const timestamp = new Date(now - Math.random() * 7 * 24 * 60 * 60 * 1000);
            
            activities.push({
                type,
                user: users[Math.floor(Math.random() * users.length)],
                book: books[Math.floor(Math.random() * books.length)],
                timestamp: timestamp.toISOString(),
                icon: type.includes('borrowing') ? 'book-copy' : type.includes('book') ? 'book' : 'user',
                color: type.includes('overdue') ? 'red' : type.includes('returned') ? 'green' : 'blue'
            });
        }
        
        return activities.sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp));
    }
}

// Export
window.ActivityFeed = ActivityFeed;

if (typeof module !== 'undefined' && module.exports) {
    module.exports = ActivityFeed;
}
