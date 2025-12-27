/**
 * Analytics Dashboard Widgets
 * Modern analytics components with interactive charts
 */

class AnalyticsWidget {
    constructor(options = {}) {
        this.container = options.container;
        this.type = options.type || 'stat'; // stat, chart, trend
        this.title = options.title;
        this.value = options.value;
        this.change = options.change;
        this.data = options.data || [];
        this.init();
    }

    init() {
        this.render();
    }

    render() {
        if (this.type === 'stat') {
            this.renderStatWidget();
        } else if (this.type === 'chart') {
            this.renderChartWidget();
        } else if (this.type === 'trend') {
            this.renderTrendWidget();
        }
    }

    renderStatWidget() {
        const changeClass = this.change >= 0 ? 'positive' : 'negative';
        const changeIcon = this.change >= 0 ? 'trending-up' : 'trending-down';
        
        const html = `
            <div class="analytics-widget">
                <div class="widget-header">
                    <h3 class="widget-title">${this.title}</h3>
                </div>
                <div class="widget-value">${this.value}</div>
                ${this.change !== undefined ? `
                    <div class="widget-change ${changeClass}">
                        <i data-lucide="${changeIcon}"></i>
                        ${Math.abs(this.change)}% dari bulan lalu
                    </div>
                ` : ''}
            </div>
        `;

        this.container.innerHTML = html;
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    renderChartWidget() {
        const html = `
            <div class="analytics-widget" style="min-height: 300px;">
                <div class="widget-header">
                    <h3 class="widget-title">${this.title}</h3>
                </div>
                <canvas id="widget-chart-${Date.now()}"></canvas>
            </div>
        `;

        this.container.innerHTML = html;
        // Chart initialization would happen here with Chart.js
    }

    renderTrendWidget() {
        const html = `
            <div class="analytics-widget">
                <div class="widget-header">
                    <h3 class="widget-title">${this.title}</h3>
                    <div class="progress-circle">
                        <svg viewBox="0 0 100 100">
                            <circle class="progress-circle-bg" cx="50" cy="50" r="42"></circle>
                            <circle class="progress-circle-fill" cx="50" cy="50" r="42" 
                                    style="stroke-dasharray: ${this.value * 2.64} 264;"></circle>
                            <defs>
                                <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" style="stop-color:#8b5cf6" />
                                    <stop offset="100%" style="stop-color:#6366f1" />
                                </linearGradient>
                            </defs>
                        </svg>
                        <div class="progress-circle-text">${this.value}%</div>
                    </div>
                </div>
            </div>
        `;

        this.container.innerHTML = html;
    }

    update(newValue, newChange) {
        this.value = newValue;
        if (newChange !== undefined) {
            this.change = newChange;
        }
        this.render();
    }
}

/**
 * Calendar Widget
 */
class CalendarWidget {
    constructor(options = {}) {
        this.container = options.container;
        this.events = options.events || [];
        this.onDateClick = options.onDateClick || (() => {});
        this.currentDate = new Date();
        this.init();
    }

    init() {
        this.render();
        this.attachEventListeners();
    }

    render() {
        const year = this.currentDate.getFullYear();
        const month = this.currentDate.getMonth();
        
        const html = `
            <div class="calendar-widget">
                <div class="calendar-header">
                    <h3 class="calendar-month">${this.getMonthName(month)} ${year}</h3>
                    <div class="calendar-nav">
                        <button class="calendar-nav-btn" data-action="prev">
                            <i data-lucide="chevron-left"></i>
                        </button>
                        <button class="calendar-nav-btn" data-action="today">
                            <i data-lucide="calendar"></i>
                        </button>
                        <button class="calendar-nav-btn" data-action="next">
                            <i data-lucide="chevron-right"></i>
                        </button>
                    </div>
                </div>
                <div class="calendar-weekdays">
                    ${['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'].map(day => 
                        `<div class="calendar-weekday">${day}</div>`
                    ).join('')}
                </div>
                <div class="calendar-days">
                    ${this.renderDays(year, month)}
                </div>
            </div>
        `;

        this.container.innerHTML = html;
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    renderDays(year, month) {
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const daysInPrevMonth = new Date(year, month, 0).getDate();
        const today = new Date();
        
        let html = '';

        // Previous month days
        for (let i = firstDay - 1; i >= 0; i--) {
            const day = daysInPrevMonth - i;
            html += `<div class="calendar-day other-month">${day}</div>`;
        }

        // Current month days
        for (let day = 1; day <= daysInMonth; day++) {
            const date = new Date(year, month, day);
            const isToday = date.toDateString() === today.toDateString();
            const hasEvent = this.hasEventOnDate(date);
            const classes = ['calendar-day'];
            
            if (isToday) classes.push('today');
            if (hasEvent) classes.push('has-event');

            html += `<div class="${classes.join(' ')}" data-date="${date.toISOString()}">${day}</div>`;
        }

        // Next month days
        const totalCells = firstDay + daysInMonth;
        const remainingCells = totalCells % 7 === 0 ? 0 : 7 - (totalCells % 7);
        for (let day = 1; day <= remainingCells; day++) {
            html += `<div class="calendar-day other-month">${day}</div>`;
        }

        return html;
    }

    hasEventOnDate(date) {
        return this.events.some(event => {
            const eventDate = new Date(event.date);
            return eventDate.toDateString() === date.toDateString();
        });
    }

    attachEventListeners() {
        const navButtons = this.container.querySelectorAll('.calendar-nav-btn');
        navButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                const action = e.currentTarget.dataset.action;
                if (action === 'prev') {
                    this.currentDate.setMonth(this.currentDate.getMonth() - 1);
                } else if (action === 'next') {
                    this.currentDate.setMonth(this.currentDate.getMonth() + 1);
                } else if (action === 'today') {
                    this.currentDate = new Date();
                }
                this.render();
                this.attachEventListeners();
            });
        });

        const days = this.container.querySelectorAll('.calendar-day:not(.other-month)');
        days.forEach(day => {
            day.addEventListener('click', (e) => {
                const date = e.currentTarget.dataset.date;
                if (date) {
                    this.onDateClick(new Date(date));
                }
            });
        });
    }

    getMonthName(month) {
        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                       'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        return months[month];
    }

    addEvent(event) {
        this.events.push(event);
        this.render();
        this.attachEventListeners();
    }
}

/**
 * Achievement Badge Component
 */
class AchievementBadge {
    constructor(achievement) {
        this.achievement = achievement;
    }

    render() {
        const tierClass = this.achievement.tier || 'default';
        const lockedClass = this.achievement.locked ? 'locked' : '';

        return `
            <div class="achievement-badge ${tierClass} ${lockedClass}">
                <div class="achievement-icon">
                    <i data-lucide="${this.achievement.icon || 'award'}"></i>
                </div>
                <h4 class="achievement-name">${this.achievement.name}</h4>
                <p class="achievement-description">${this.achievement.description}</p>
                ${this.achievement.progress !== undefined ? `
                    <div class="progress-bar" style="margin-top: 8px;">
                        <div class="progress-fill" style="width: ${this.achievement.progress}%"></div>
                    </div>
                ` : ''}
            </div>
        `;
    }

    static renderGrid(achievements, container) {
        const html = `
            <div class="grid grid-cols-4" style="gap: var(--spacing-lg);">
                ${achievements.map(achievement => new AchievementBadge(achievement).render()).join('')}
            </div>
        `;
        
        container.innerHTML = html;
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }
}

// Export for use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { AnalyticsWidget, CalendarWidget, AchievementBadge };
}
