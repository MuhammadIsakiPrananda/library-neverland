<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Library Neverland</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        /* Modern Login Page Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --primary-blue: #3b82f6;
            --secondary-blue: #60a5fa;
            --accent-blue: #2563eb;
            --light-blue: #dbeafe;
            --background-light: #f0f9ff;
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(59, 130, 246, 0.2);
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            
            --spacing-xs: 0.5rem;
            --spacing-sm: 0.75rem;
            --spacing-md: 1rem;
            --spacing-lg: 1.5rem;
            --spacing-xl: 2rem;
            --spacing-2xl: 3rem;
            --spacing-3xl: 4rem;
            
            --radius-sm: 0.75rem;
            --radius-md: 1rem;
            --radius-lg: 1.5rem;
            --radius-xl: 2rem;
            
            --transition-fast: 200ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-normal: 300ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-slow: 500ms cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        body {
            min-height: 100vh;
            overflow-x: hidden;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 50%, #bfdbfe 100%);
            position: relative;
        }
        
        /* Simplified Animated Background */
        .background-wrapper {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
        }
        
        .gradient-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
            animation: float-smooth 20s ease-in-out infinite;
        }
        
        .orb-1 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.15), transparent);
            top: -10%;
            left: -10%;
            animation-delay: 0s;
        }
        
        .orb-2 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(96, 165, 250, 0.15), transparent);
            bottom: -10%;
            right: -10%;
            animation-delay: -7s;
        }
        
        .orb-3 {
            width: 350px;
            height: 350px;
            background: radial-gradient(circle, rgba(147, 197, 253, 0.15), transparent);
            top: 40%;
            right: 20%;
            animation-delay: -14s;
        }
        
        @keyframes float-smooth {
            0%, 100% {
                transform: translate(0, 0) scale(1);
            }
            33% {
                transform: translate(50px, -50px) scale(1.1);
            }
            66% {
                transform: translate(-30px, 30px) scale(0.9);
            }
        }
        
        /* Main Container */
        .login-container {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: var(--spacing-lg);
        }
        
        /* Login Card */
        .login-card {
            width: 100%;
            max-width: 1100px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
            background: var(--glass-bg);
            backdrop-filter: blur(40px);
            -webkit-backdrop-filter: blur(40px);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: 
                0 20px 60px rgba(59, 130, 246, 0.15),
                0 0 0 1px rgba(255, 255, 255, 0.5),
                inset 0 0 60px rgba(255, 255, 255, 0.3);
            animation: card-entrance 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        @keyframes card-entrance {
            0% {
                opacity: 0;
                transform: translateY(30px) scale(0.96);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        /* Branding Section */
        .branding-section {
            padding: var(--spacing-3xl) var(--spacing-2xl);
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(147, 197, 253, 0.1) 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .branding-section::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(147, 197, 253, 0.2), transparent);
            border-radius: 50%;
            top: -100px;
            right: -100px;
            animation: pulse-glow 8s ease-in-out infinite;
        }
        
        @keyframes pulse-glow {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.2); }
        }
        
        /* Elegant Modern Logo Effects */
        .logo-wrapper {
            position: relative;
            margin-bottom: var(--spacing-xl);
            z-index: 1;
            padding: 1rem;
        }
        
        /* Soft ambient glow */
        .logo-wrapper::before {
            content: '';
            position: absolute;
            inset: -30px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.1), transparent 60%);
            border-radius: 50%;
            z-index: -1;
        }
        
        .branding-section img {
            display: block;
            filter: 
                drop-shadow(0 8px 24px rgba(59, 130, 246, 0.2))
                drop-shadow(0 0 20px rgba(59, 130, 246, 0.1));
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 20%;
        }
        
        /* Elegant hover state - no background color */
        .logo-wrapper:hover img {
            filter: 
                drop-shadow(0 12px 32px rgba(59, 130, 246, 0.3))
                drop-shadow(0 0 40px rgba(59, 130, 246, 0.25))
                brightness(1.05);
            transform: translateY(-5px) scale(1.02);
        }
        
        /* Brand Content */
        .brand-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: var(--spacing-sm);
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-blue) 50%, var(--secondary-blue) 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: shimmer 3s linear infinite;
            letter-spacing: -0.02em;
            position: relative;
            z-index: 1;
        }
        
        @keyframes shimmer {
            0% { background-position: 0% center; }
            100% { background-position: 200% center; }
        }
        
        .brand-tagline {
            font-size: 1rem;
            color: var(--text-secondary);
            margin-bottom: var(--spacing-2xl);
            font-weight: 400;
            letter-spacing: 0.05em;
            position: relative;
            z-index: 1;
        }
        
        /* Feature Badges */
        .feature-badges {
            display: flex;
            gap: var(--spacing-sm);
            flex-wrap: wrap;
            justify-content: center;
            position: relative;
            z-index: 1;
        }
        
        .badge {
            padding: var(--spacing-sm) var(--spacing-md);
            background: rgba(59, 130, 246, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 2rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--primary-blue);
            display: flex;
            align-items: center;
            gap: var(--spacing-xs);
            transition: all var(--transition-normal);
        }
        
        .badge:hover {
            background: rgba(59, 130, 246, 0.2);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
        }
        
        /* Form Section */
        .form-section {
            padding: var(--spacing-2xl);
            background: rgba(255, 255, 255, 0.5);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .form-header {
            margin-bottom: var(--spacing-2xl);
            text-align: center;
        }
        
        .form-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: var(--spacing-xs);
            letter-spacing: -0.02em;
        }
        
        .form-subtitle {
            color: var(--text-secondary);
            font-size: 0.95rem;
            font-weight: 400;
        }
        
        /* Alert Messages */
        .alert {
            padding: var(--spacing-md);
            border-radius: var(--radius-md);
            margin-bottom: var(--spacing-lg);
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: start;
            gap: var(--spacing-sm);
            animation: slide-in 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            backdrop-filter: blur(10px);
        }
        
        @keyframes slide-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #6ee7b7;
        }
        
        /* Input Groups */
        .input-group {
            position: relative;
            margin-bottom: var(--spacing-lg);
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .floating-label {
            position: absolute;
            left: 3.5rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 0.95rem;
            font-weight: 500;
            pointer-events: none;
            transition: all var(--transition-normal);
            background: transparent;
            padding: 0 0.25rem;
        }
        
        .floating-input {
            width: 100%;
            padding: 1.125rem 1.25rem 1.125rem 3.5rem;
            background: rgba(255, 255, 255, 0.8);
            border: 2px solid rgba(59, 130, 246, 0.2);
            border-radius: var(--radius-md);
            font-size: 1rem;
            color: var(--text-primary);
            font-weight: 500;
            transition: all var(--transition-normal);
            outline: none;
            font-family: 'Inter', sans-serif;
        }
        
        .floating-input::placeholder {
            color: transparent;
        }
        
        .floating-input:focus,
        .floating-input:not(:placeholder-shown) {
            background: rgba(255, 255, 255, 0.95);
            border-color: var(--primary-blue);
        }
        
        .floating-input:focus {
            box-shadow: 
                0 0 0 4px rgba(59, 130, 246, 0.15),
                0 8px 20px rgba(59, 130, 246, 0.2);
        }
        
        .floating-input:focus ~ .floating-label,
        .floating-input:not(:placeholder-shown) ~ .floating-label {
            top: -0.5rem;
            left: 2.75rem;
            font-size: 0.75rem;
            color: var(--primary-blue);
            background: linear-gradient(to bottom, transparent 50%, rgba(255, 255, 255, 0.95) 50%);
        }
        
        .input-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            transition: all var(--transition-normal);
            pointer-events: none;
        }
        
        .floating-input:focus ~ .input-icon {
            color: var(--primary-blue);
        }
        
        .password-toggle {
            position: absolute;
            right: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(59, 130, 246, 0.08);
            border: 1px solid rgba(59, 130, 246, 0.2);
            color: var(--text-secondary);
            cursor: pointer;
            padding: 0.5rem;
            border-radius: var(--radius-sm);
            transition: all var(--transition-normal);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Diagonal slash effect when password is visible */
        .password-toggle.showing::before {
            content: '';
            position: absolute;
            width: 24px;
            height: 2px;
            background: var(--primary-blue);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            z-index: 1;
            pointer-events: none;
            border-radius: 1px;
        }
        
        .password-toggle:hover {
            background: rgba(59, 130, 246, 0.15);
            border-color: var(--primary-blue);
            color: var(--primary-blue);
            transform: translateY(-50%) scale(1.05);
        }
        
        .password-toggle:active {
            transform: translateY(-50%) scale(0.98);
        }



        
        /* Remember & Forgot */
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: var(--spacing-lg);
            font-size: 0.875rem;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: var(--spacing-xs);
            cursor: pointer;
            color: var(--text-secondary);
            font-weight: 500;
            transition: color var(--transition-fast);
        }
        
        .remember-me:hover {
            color: var(--text-primary);
        }
        
        .custom-checkbox {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--primary-purple);
        }
        
        .forgot-link {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
            transition: all var(--transition-normal);
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .forgot-link:hover {
            color: var(--accent-blue);
            transform: translateX(2px);
        }
        
        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 1.125rem;
            background: linear-gradient(135deg, var(--primary-blue), var(--accent-blue));
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: var(--radius-md);
            color: white;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--spacing-sm);
            position: relative;
            overflow: hidden;
            transition: all var(--transition-normal);
            box-shadow: 
                0 10px 25px rgba(59, 130, 246, 0.3),
                inset 0 0 20px rgba(255, 255, 255, 0.2);
            letter-spacing: 0.05em;
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }
        
        .submit-btn:hover::before {
            transform: translateX(100%);
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 
                0 15px 35px rgba(59, 130, 246, 0.4),
                0 0 0 2px rgba(59, 130, 246, 0.2),
                inset 0 0 30px rgba(255, 255, 255, 0.25);
        }
        
        .submit-btn:active {
            transform: translateY(0);
        }
        
        .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            display: none;
        }
        
        .submit-btn.loading .spinner {
            display: block;
        }
        
        .submit-btn.loading .btn-content {
            display: none;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Divider */
        .divider {
            margin: var(--spacing-xl) 0;
            text-align: center;
            position: relative;
            display: flex;
            align-items: center;
            gap: var(--spacing-md);
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(
                to right,
                transparent,
                rgba(59, 130, 246, 0.3),
                rgba(59, 130, 246, 0.15),
                transparent
            );
        }
        
        .divider::before {
            background: linear-gradient(
                to right,
                transparent,
                rgba(59, 130, 246, 0.15),
                rgba(59, 130, 246, 0.3)
            );
        }
        
        .divider-text {
            position: relative;
            padding: 0.375rem var(--spacing-md);
            color: var(--text-secondary);
            font-size: 0.8125rem;
            font-weight: 600;
            letter-spacing: 0.025em;
            white-space: nowrap;
        }
        
        /* Register Section */
        .register-section {
            text-align: center;
            padding: var(--spacing-lg);
            background: rgba(59, 130, 246, 0.05);
            border: 1px solid rgba(59, 130, 246, 0.15);
            border-radius: var(--radius-md);
            transition: all var(--transition-normal);
        }
        
        .register-section:hover {
            background: rgba(59, 130, 246, 0.08);
            border-color: rgba(59, 130, 246, 0.25);
        }
        
        .register-text {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: var(--spacing-sm);
            font-weight: 500;
        }
        
        .register-link {
            display: inline-flex;
            align-items: center;
            gap: var(--spacing-xs);
            padding: var(--spacing-sm) var(--spacing-lg);
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: var(--radius-md);
            color: var(--primary-blue);
            font-size: 0.925rem;
            font-weight: 700;
            text-decoration: none;
            transition: all var(--transition-normal);
        }
        
        .register-link:hover {
            background: rgba(59, 130, 246, 0.2);
            border-color: var(--primary-blue);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
            color: var(--accent-blue);
        }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .login-card {
                grid-template-columns: 1fr;
                max-width: 500px;
            }
            
            .branding-section {
                padding: var(--spacing-2xl) var(--spacing-xl);
            }
            
            .logo-wrapper::after {
                inset: -20px;
            }
            
            .branding-section img {
                width: 150px;
                height: 150px;
            }
            
            .brand-title {
                font-size: 2rem;
            }
            
            .form-title {
                font-size: 1.75rem;
            }
        }
        
        @media (max-width: 640px) {
            .login-container {
                padding: var(--spacing-md);
            }
            
            .form-section {
                padding: var(--spacing-xl) var(--spacing-lg);
            }
            
            .branding-section {
                padding: var(--spacing-xl) var(--spacing-lg);
            }
            
            .logo-wrapper::before {
                inset: -20px;
            }
            
            .branding-section img {
                width: 120px;
                height: 120px;
            }
            
            .brand-title {
                font-size: 1.75rem;
            }
            
            .form-title {
                font-size: 1.5rem;
            }
            
            .feature-badges {
                gap: var(--spacing-xs);
            }
            
            .badge {
                font-size: 0.8125rem;
                padding: 0.5rem 0.875rem;
            }
            
            .floating-input {
                font-size: 1rem;
                padding: 1rem 1rem 1rem 3.25rem;
            }
            
            .submit-btn {
                padding: 1rem;
                font-size: 0.95rem;
            }
        }
        
        @media (max-width: 375px) {
            .login-card {
                border-radius: var(--radius-lg);
            }
            
            .brand-title {
                font-size: 1.5rem;
            }
            
            .feature-badges {
                flex-direction: column;
                width: 100%;
            }
            
            .badge {
                width: 100%;
                justify-content: center;
            }
        }
        
        /* Accessibility */
        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
        
        /* Focus Visible */
        *:focus-visible {
            outline: 2px solid var(--primary-purple);
            outline-offset: 2px;
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="background-wrapper">
        <div class="gradient-orb orb-1"></div>
        <div class="gradient-orb orb-2"></div>
        <div class="gradient-orb orb-3"></div>
    </div>
    
    <div class="login-container">
        <div class="login-card">
            <!-- Branding Section -->
            <div class="branding-section">
                <div class="logo-wrapper">
                    <img src="{{ asset('images/Logo Perpustakaan.png') }}" alt="Library Neverland Logo" style="width: 180px; height: 180px; object-fit: contain;">
                </div>
                
                <div class="brand-content">
                    <h1 class="brand-title">Library Neverland</h1>
                    <p class="brand-tagline">Streamline Your Library Operations with Smart Digital Solutions</p>
                    
                    <div class="feature-badges">
                        <div class="badge">
                            <i data-lucide="book-open" style="width: 16px; height: 16px;"></i>
                            <span>Book Catalog</span>
                        </div>
                        <div class="badge">
                            <i data-lucide="users" style="width: 16px; height: 16px;"></i>
                            <span>Member Management</span>
                        </div>
                        <div class="badge">
                            <i data-lucide="history" style="width: 16px; height: 16px;"></i>
                            <span>Borrowing Tracking</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Section -->
            <div class="form-section">
                <div class="form-header">
                    <h2 class="form-title">Welcome Back</h2>
                    <p class="form-subtitle">Sign in to continue to your account</p>
                </div>
                
                <!-- Alerts -->
                @if($errors->any())
                    <div class="alert alert-error">
                        <i data-lucide="alert-circle" style="width: 18px; height: 18px; flex-shrink: 0;"></i>
                        <div>
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif
                
                @if(session('success'))
                    <div class="alert alert-success" id="successAlert">
                        <i data-lucide="check-circle" style="width: 18px; height: 18px; flex-shrink: 0;"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                
                <!-- Login Form -->
                <form action="{{ route('login') }}" method="POST" id="loginForm">
                    @csrf
                    
                    <div class="input-group">
                        <div class="input-wrapper">
                            <input 
                                type="email" 
                                name="email" 
                                id="email"
                                class="floating-input" 
                                placeholder="Email"
                                value="{{ old('email') }}" 
                                required 
                                autofocus
                            >
                            <label for="email" class="floating-label">Email Address</label>
                            <i data-lucide="mail" class="input-icon" style="width: 20px; height: 20px;"></i>
                        </div>
                    </div>
                    
                    <div class="input-group">
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                name="password" 
                                id="password"
                                class="floating-input" 
                                placeholder="Password"
                                required
                            >
                            <label for="password" class="floating-label">Password</label>
                            <i data-lucide="lock" class="input-icon" style="width: 20px; height: 20px;"></i>
                            <button type="button" class="password-toggle" id="togglePassword" aria-label="Toggle password visibility">
                                <i data-lucide="eye" style="width: 18px; height: 18px;"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="remember-forgot">
                        <label class="remember-me">
                            <input type="checkbox" name="remember" id="remember" class="custom-checkbox">
                            <span>Remember me</span>
                        </label>
                        <a href="{{ route('password.request') }}" class="forgot-link">
                            Forgot Password?
                        </a>
                    </div>
                    
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <div class="spinner"></div>
                        <div class="btn-content">
                            <i data-lucide="log-in" style="width: 20px; height: 20px;"></i>
                            <span>Sign In</span>
                        </div>
                    </button>
                </form>
                
                <div class="divider">
                    <span class="divider-text">New here?</span>
                </div>
                
                <div class="register-section">
                    <p class="register-text">Don't have an account yet?</p>
                    <a href="{{ route('register') }}" class="register-link">
                        <i data-lucide="user-plus" style="width: 18px; height: 18px;"></i>
                        <span>Create Account</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Password toggle
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        
        if (togglePassword) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Add 'showing' class when password is visible
                if (type === 'text') {
                    this.classList.add('showing');
                } else {
                    this.classList.remove('showing');
                }
                
                const icon = this.querySelector('i');
                icon.setAttribute('data-lucide', type === 'password' ? 'eye' : 'eye-off');
                lucide.createIcons();
            });
        }
        
        // Form submission
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        
        if (loginForm) {
            loginForm.addEventListener('submit', function() {
                submitBtn.classList.add('loading');
            });
        }
        
        // Auto-dismiss success alert
        const successAlert = document.getElementById('successAlert');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.opacity = '0';
                successAlert.style.transform = 'translateY(-10px)';
                setTimeout(() => successAlert.remove(), 300);
            }, 5000);
        }
    </script>
</body>
</html>
