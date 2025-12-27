@extends('layouts.app')

@section('title', 'Dashboard - Library Neverland')

@section('content')
<div class="dashboard-container">
    <!-- Welcome Header -->
    <div class="welcome-header">
        <div class="welcome-content">
            <h1 class="welcome-title">Welcome back, {{ Auth::user()->name }}! 👋</h1>
            <p class="welcome-subtitle">Here's what's happening with your library today.</p>
        </div>
        <div class="welcome-actions">
            <button class="action-btn" onclick="window.location.reload()" title="Refresh">
                <i data-lucide="refresh-cw"></i>
            </button>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="quick-stats">
        <!-- Total Books -->
        <div class="stat-box stat-blue">
            <div class="stat-header">
                <div class="stat-icon-circle">
                    <i data-lucide="book-open"></i>
                </div>
                <div class="stat-badge">
                    <i data-lucide="package"></i>
                    <span>{{ number_format($availableBooks) }} available</span>
                </div>
            </div>
            <div class="stat-body">
                <div class="stat-label">Total Books</div>
                <div class="stat-number">{{ number_format($totalBooksQuantity) }}</div>
                <div class="stat-description">{{ number_format($totalBooks) }} unique titles in collection</div>
            </div>
        </div>

        <!-- Active Members -->
        <div class="stat-box stat-green">
            <div class="stat-header">
                <div class="stat-icon-circle">
                    <i data-lucide="users"></i>
                </div>
                @if($newMembersThisMonth > 0)
                <div class="stat-badge">
                    <i data-lucide="user-plus"></i>
                    <span>+{{ $newMembersThisMonth }} this month</span>
                </div>
                @endif
            </div>
            <div class="stat-body">
                <div class="stat-label">Active Members</div>
                <div class="stat-number">{{ number_format($totalMembers) }}</div>
                <div class="stat-description">Registered library members</div>
            </div>
        </div>

        <!-- Active Borrowings -->
        <div class="stat-box stat-purple">
            <div class="stat-header">
                <div class="stat-icon-circle">
                    <i data-lucide="book-copy"></i>
                </div>
                @if($borrowingGrowth != 0)
                <div class="stat-badge {{ $borrowingGrowth > 0 ? 'badge-success' : 'badge-warning' }}">
                    <i data-lucide="{{ $borrowingGrowth > 0 ? 'trending-up' : 'trending-down' }}"></i>
                    <span>{{ $borrowingGrowth > 0 ? '+' : '' }}{{ $borrowingGrowth }}%</span>
                </div>
                @endif
            </div>
            <div class="stat-body">
                <div class="stat-label">Current Loans</div>
                <div class="stat-number">{{ number_format($activeBorrowings) }}</div>
                <div class="stat-description">Books currently borrowed</div>
            </div>
        </div>

        <!-- Overdue Items -->
        <div class="stat-box stat-red">
            <div class="stat-header">
                <div class="stat-icon-circle">
                    <i data-lucide="alert-circle"></i>
                </div>
                @if($overdueCount > 0)
                <div class="stat-badge badge-danger">
                    <i data-lucide="alert-triangle"></i>
                    <span>Urgent</span>
                </div>
                @endif
            </div>
            <div class="stat-body">
                <div class="stat-label">Overdue Returns</div>
                <div class="stat-number">{{ number_format($overdueCount) }}</div>
                <div class="stat-description">Items requiring attention</div>
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="dashboard-grid">
        <!-- Left Column -->
        <div class="grid-left">
            <!-- Monthly Chart -->
            <div class="modern-card">
                <div class="card-header-modern">
                    <div class="header-icon">
                        <i data-lucide="trending-up"></i>
                    </div>
                    <div class="header-content">
                        <h3 class="card-title-modern">Borrowing Trends</h3>
                        <p class="card-subtitle-modern">Last 6 months activity</p>
                    </div>
                </div>
                <div class="card-body-modern">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="modern-card" style="overflow: hidden;">
                <div class="card-header-modern">
                    <div class="header-icon">
                        <i data-lucide="activity"></i>
                    </div>
                    <div class="header-content">
                        <h3 class="card-title-modern">Recent Activity</h3>
                        <p class="card-subtitle-modern">Latest borrowing transactions</p>
                    </div>
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <div id="activity-live-indicator" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 0.75rem; background: rgba(16, 185, 129, 0.1); border-radius: 0.5rem;">
                            <div style="width: 8px; height: 8px; background: #10b981; border-radius: 50%; animation: pulse 2s ease-in-out infinite;"></div>
                            <span style="font-size: 0.75rem; font-weight: 600; color: #10b981; text-transform: uppercase;">Live</span>
                        </div>
                        <a href="{{ route('borrowings.index') }}" class="link-btn">
                            <span>View All</span>
                            <i data-lucide="arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body-modern" style="padding: 1rem;">
                    <div id="activity-list-container" class="activity-list" style="display: flex; flex-direction: column; gap: 0.875rem;">
                        @forelse($recentBorrowings->take(6) as $borrowing)
                            @include('partials.activity-item', ['borrowing' => $borrowing])
                        @empty
                        <div id="activity-empty-state" class="empty-state-small" style="padding: 3rem 1.5rem; text-align: center; color: var(--text-muted);">
                            <div style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, rgba(26, 77, 122, 0.05) 0%, rgba(26, 77, 122, 0.08) 100%); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem; border: 2px solid rgba(26, 77, 122, 0.1);">
                                <i data-lucide="inbox" style="width: 36px; height: 36px; color: var(--text-muted);"></i>
                            </div>
                            <p style="font-size: 1rem; font-weight: 600; margin: 0 0 0.5rem; color: var(--text-primary);">No recent activity</p>
                            <p style="font-size: 0.875rem; margin: 0; color: var(--text-muted);">Borrowing transactions will appear here</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="grid-right">
            <!-- Category Chart -->
            <div class="modern-card">
                <div class="card-header-modern">
                    <div class="header-icon">
                        <i data-lucide="pie-chart"></i>
                    </div>
                    <div class="header-content">
                        <h3 class="card-title-modern">Collection</h3>
                        <p class="card-subtitle-modern">Books by category</p>
                    </div>
                </div>
                <div class="card-body-modern">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>

            <!-- Popular Books -->
            <div class="modern-card">
                <div class="card-header-modern">
                    <div class="header-icon">
                        <i data-lucide="star"></i>
                    </div>
                    <div class="header-content">
                        <h3 class="card-title-modern">Most Popular</h3>
                        <p class="card-subtitle-modern">Top borrowed books</p>
                    </div>
                    <a href="{{ route('books.index') }}" class="link-btn">
                        <span>View All</span>
                        <i data-lucide="arrow-right"></i>
                    </a>
                </div>
                <div class="card-body-modern">
                    <div class="popular-list">
                        @forelse($popularBooks as $index => $book)
                        <div class="popular-item">
                            <div class="popular-rank rank-{{ $index + 1 }}">{{ $index + 1 }}</div>
                            <div class="popular-content">
                                <div class="popular-title">{{ $book->title }}</div>
                                <div class="popular-meta">{{ $book->author }}</div>
                            </div>
                            <div class="popular-stat">
                                <i data-lucide="bar-chart-3"></i>
                                <span>{{ $book->borrowings_count }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state-small">
                            <i data-lucide="book-open"></i>
                            <p>No data available</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Alerts (if any) -->
            @if($overdueBorrowings->count() > 0 || $dueTodayBorrowings->count() > 0)
            <div class="modern-card alert-card">
                <div class="card-header-modern">
                    <div class="header-icon icon-danger">
                        <i data-lucide="bell"></i>
                    </div>
                    <div class="header-content">
                        <h3 class="card-title-modern">Alerts</h3>
                        <p class="card-subtitle-modern">{{ $overdueBorrowings->count() + $dueTodayBorrowings->count() }} items need attention</p>
                    </div>
                </div>
                <div class="card-body-modern">
                    <div class="alert-list">
                        @foreach($overdueBorrowings->take(3) as $borrowing)
                        <div class="alert-item-compact">
                            <div class="alert-icon-small">
                                <i data-lucide="alert-circle"></i>
                            </div>
                            <div class="alert-content-small">
                                <div class="alert-title-small">{{ Str::limit($borrowing->book->title, 30) }}</div>
                                <div class="alert-meta-small">{{ \Carbon\Carbon::parse($borrowing->due_date)->diffForHumans() }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Initialize Icons
    lucide.createIcons();

    // Activity Item Hover Effects
    document.querySelectorAll('.activity-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            if (isDark) {
                this.style.background = 'linear-gradient(135deg, rgba(30, 41, 59, 0.9) 0%, rgba(51, 65, 85, 0.9) 100%)';
            } else {
                this.style.background = 'linear-gradient(135deg, rgba(255, 255, 255, 1) 0%, rgba(26, 77, 122, 0.03) 100%)';
            }
            this.style.transform = 'translateY(-2px) scale(1.01)';
            this.style.boxShadow = isDark ? '0 8px 24px rgba(59, 130, 246, 0.2)' : '0 8px 24px rgba(26, 77, 122, 0.12)';
            this.style.borderColor = isDark ? 'rgba(59, 130, 246, 0.3)' : 'rgba(26, 77, 122, 0.15)';
        });
        item.addEventListener('mouseleave', function() {
            const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
            if (isDark) {
                this.style.background = 'linear-gradient(135deg, rgba(30, 41, 59, 0.6) 0%, rgba(51, 65, 85, 0.7) 100%)';
            } else {
                this.style.background = 'linear-gradient(135deg, rgba(255, 255, 255, 0.8) 0%, rgba(255, 255, 255, 0.95) 100%)';
            }
            this.style.transform = 'translateY(0) scale(1)';
            this.style.boxShadow = isDark ? '0 2px 4px rgba(0, 0, 0, 0.2)' : '0 2px 4px rgba(0, 0, 0, 0.04)';
            this.style.borderColor = isDark ? 'rgba(148, 163, 184, 0.12)' : 'rgba(26, 77, 122, 0.08)';
        });
    });

    // Chart Defaults
    Chart.defaults.font.family = "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif";
    Chart.defaults.color = '#64748b';

    // Monthly Trends Chart
    const monthlyCtx = document.getElementById('monthlyChart');
    if (monthlyCtx) {
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_column($monthlyStats, 'month')) !!},
                datasets: [{
                    label: 'Borrowed',
                    data: {!! json_encode(array_column($monthlyStats, 'count')) !!},
                    borderColor: '#3b82f6',
                    backgroundColor: (context) => {
                        const ctx = context.chart.ctx;
                        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
                        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.1)');
                        gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');
                        return gradient;
                    },
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 5,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 7
                }, {
                    label: 'Returned',
                    data: {!! json_encode(array_column($monthlyStats, 'returned')) !!},
                    borderColor: '#10b981',
                    backgroundColor: (context) => {
                        const ctx = context.chart.ctx;
                        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
                        gradient.addColorStop(0, 'rgba(16, 185, 129, 0.1)');
                        gradient.addColorStop(1, 'rgba(16, 185, 129, 0)');
                        return gradient;
                    },
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 5,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        align: 'end',
                        labels: {
                            boxWidth: 8,
                            boxHeight: 8,
                            padding: 16,
                            font: { size: 12, weight: '600' },
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        padding: 12,
                        borderRadius: 8,
                        titleFont: { size: 13, weight: '700' },
                        bodyFont: { size: 12, weight: '500' },
                        displayColors: true,
                        boxPadding: 6
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.04)',
                            drawBorder: false
                        },
                        ticks: {
                            padding: 10,
                            font: { size: 11, weight: '500' }
                        }
                    },
                    x: {
                        grid: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            padding: 10,
                            font: { size: 11, weight: '500' }
                        }
                    }
                }
            }
        });
    }

    // Category Chart
    const categoryCtx = document.getElementById('categoryChart');
    if (categoryCtx) {
        const categoryData = {!! json_encode($categoryStats) !!};
        const categoryLabels = categoryData.map(item => item.category);
        const categoryValues = categoryData.map(item => item.total_books);

        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryValues,
                    backgroundColor: [
                        '#3b82f6',
                        '#10b981',
                        '#f59e0b',
                        '#ef4444',
                        '#8b5cf6',
                        '#ec4899',
                        '#14b8a6',
                        '#f97316'
                    ],
                    borderWidth: 0,
                    borderRadius: 8,
                    spacing: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom',
                        labels: {
                            boxWidth: 10,
                            boxHeight: 10,
                            padding: 12,
                            font: { size: 11, weight: '600' },
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.95)',
                        padding: 12,
                        borderRadius: 8,
                        titleFont: { size: 13, weight: '700' },
                        bodyFont: { size: 12, weight: '500' },
                        displayColors: true,
                        boxPadding: 6,
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.parsed / total) * 100).toFixed(1);
                                return `${context.label}: ${context.parsed} books (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
</script>

<!-- Real-time Activity Feed -->
@vite(['resources/js/realtime-activity.js'])

<style>
@keyframes pulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.7;
        transform: scale(1.1);
    }
}
</style>
@endpush
@endsection
