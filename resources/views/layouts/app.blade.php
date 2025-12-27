<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Library Management System')</title>
    
    <!-- Immediate Theme Application - Prevent Flash -->
    <script>
        // Apply saved theme immediately before page renders
        (function() {
            const theme = localStorage.getItem('theme') || 'light';
            if (theme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
    
    <!-- Vite CSS -->
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/css/dashboard-modern.css', 'resources/js/app.js'])
    
    <!-- Additional Styles -->
    @stack('styles')
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        .sidebar-toggle {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--primary-gradient);
            border: none;
            color: white;
            box-shadow: var(--shadow-xl);
            cursor: pointer;
        }
        
        /* Notification Badge - Show Count */
        .notification-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            font-size: 10px;
            font-weight: 700;
            min-width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            padding: 0 5px;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.4);
            animation: pulse-badge 2s infinite;
        }
        
        @keyframes pulse-badge {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }
        
        [data-theme="dark"] .notification-badge {
            background: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
            box-shadow: 0 2px 8px rgba(248, 113, 113, 0.5);
        }
        
        @media (max-width: 1024px) {
            .sidebar-toggle {
                display: flex;
                align-items: center;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <!-- Sidebar Brand -->
            <div class="sidebar-brand">
                <div class="sidebar-brand-icon">
                    <i data-lucide="book-open"></i>
                </div>
                <div class="sidebar-brand-text">
                    <span class="brand-title">Library</span>
                    <span class="brand-subtitle">Neverland</span>
                </div>
            </div>
            
            <!-- Navigation Menu -->
            <nav class="sidebar-nav-section">
                <div class="nav-section-label">Main Menu</div>
                <ul class="sidebar-nav">
                    <li class="sidebar-nav-item">
                        <a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ Request::is('/') ? 'active' : '' }}">
                            <i data-lucide="layout-dashboard"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a href="{{ route('books.index') }}" class="sidebar-nav-link {{ Request::is('books*') ? 'active' : '' }}">
                            <i data-lucide="book"></i>
                            <span>Books</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a href="{{ route('members.index') }}" class="sidebar-nav-link {{ Request::is('members*') ? 'active' : '' }}">
                            <i data-lucide="users"></i>
                            <span>Members</span>
                        </a>
                    </li>
                    <li class="sidebar-nav-item">
                        <a href="{{ route('borrowings.index') }}" class="sidebar-nav-link {{ Request::is('borrowings*') ? 'active' : '' }}">
                            <i data-lucide="book-copy"></i>
                            <span>Borrowings</span>
                        </a>
                    </li>
                </ul>
            </nav>
            
            <!-- Sidebar Footer -->
            <div class="sidebar-footer">
                <!-- User Profile Card -->
                <div class="sidebar-user-card">
                    <div class="user-avatar">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="user-info">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">{{ ucfirst(Auth::user()->role) }}</div>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="sidebar-actions">
                    <button class="sidebar-action-btn" onclick="window.notificationCenter.toggle()" data-notification-toggle title="Notifications">
                        <i data-lucide="bell"></i>
                        <span class="notification-badge" data-notification-badge style="display: none;">0</span>
                    </button>
                    
                    <button class="sidebar-action-btn" id="dark-mode-toggle" onclick="window.darkMode.toggle()" title="Toggle Dark Mode">
                        <i data-lucide="sun"></i>
                    </button>
                    
                    <form action="{{ route('logout') }}" method="POST" class="sidebar-logout-form">
                        @csrf
                        <button type="submit" class="sidebar-action-btn" title="Logout">
                            <i data-lucide="log-out"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Breadcrumbs -->
            @if(!Request::is('/'))
            <div class="breadcrumb mb-lg">
                <a href="{{ route('dashboard') }}">Dashboard</a>
                @yield('breadcrumbs')
            </div>
            @endif
            
            <!-- Flash Messages (converted to toast on page load) -->
            @if(session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    window.toast.success('{{ session('success') }}');
                });
            </script>
            @endif
            
            @if(session('error'))
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    window.toast.error('{{ session('error') }}');
                });
            </script>
            @endif
            
            @if(session('warning'))
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    window.toast.warning('{{ session('warning') }}');
                });
            </script>
            @endif
            
            @if(session('info'))
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    window.toast.info('{{ session('info') }}');
                });
            </script>
            @endif
            
            <!-- Page Content -->
            @yield('content')
        </main>
    </div>
    
    <!-- Mobile Sidebar Toggle -->
    <button class="sidebar-toggle" id="sidebarToggle">
        <i data-lucide="menu"></i>
    </button>
    
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Initialize notification badge on page load
        document.addEventListener('DOMContentLoaded', () => {
            // Ensure notification center is initialized
            if (window.notificationCenter) {
                // Initial load will set the badge
                setTimeout(() => {
                    lucide.createIcons();
                }, 100);
            }
        });
        
        // Mobile sidebar toggle
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 1024) {
                if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
        
        // Auto-dismiss alerts
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);
    </script>
    
    @stack('scripts')
</body>
</html>
