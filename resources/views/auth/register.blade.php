<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Library Neverland</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        
        /* Modern Register Page Styles - Matching Login Theme */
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
        .register-container {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: var(--spacing-lg);
        }
        
        /* Register Card */
        .register-card {
            width: 100%;
            max-width: 550px;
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
        
        /* Card Content */
        .card-content {
            padding: var(--spacing-2xl);
        }
        
        /* Header */
        .register-header {
            margin-bottom: var(--spacing-xl);
            text-align: center;
        }
        
        .register-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: var(--spacing-xs);
            letter-spacing: -0.02em;
        }
        
        .register-subtitle {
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
            color: #dc2626;
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #059669;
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
        
        /* Login Section */
        .login-section {
            text-align: center;
            padding: var(--spacing-lg);
            background: rgba(59, 130, 246, 0.05);
            border: 1px solid rgba(59, 130, 246, 0.15);
            border-radius: var(--radius-md);
            transition: all var(--transition-normal);
        }
        
        .login-section:hover {
            background: rgba(59, 130, 246, 0.08);
            border-color: rgba(59, 130, 246, 0.25);
        }
        
        .login-text {
            font-size: 0.875rem;
            color: var(--text-secondary);
            margin-bottom: var(--spacing-sm);
            font-weight: 500;
        }
        
        .login-link {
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
        
        .login-link:hover {
            background: rgba(59, 130, 246, 0.2);
            border-color: var(--primary-blue);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
            color: var(--accent-blue);
        }
        
        /* Responsive Design */
        @media (max-width: 640px) {
            .register-container {
                padding: var(--spacing-md);
            }
            
            .card-content {
                padding: var(--spacing-xl) var(--spacing-lg);
            }
            
            .register-title {
                font-size: 1.5rem;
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
            outline: 2px solid var(--primary-blue);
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
    
    <div class="register-container">
        <div class="register-card">
            <div class="card-content">
                <!-- Header -->
                <div class="register-header">
                    <h1 class="register-title">Create Account</h1>
                    <p class="register-subtitle">Join Library Neverland today</p>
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
                
                <!-- Register Form -->
                <form action="{{ route('register') }}" method="POST" id="registerForm">
                    @csrf
                    
                    <div class="input-group">
                        <div class="input-wrapper">
                            <input 
                                type="text" 
                                name="name" 
                                id="name"
                                class="floating-input" 
                                placeholder="Name"
                                value="{{ old('name') }}" 
                                required 
                                autofocus
                            >
                            <label for="name" class="floating-label">Full Name</label>
                            <i data-lucide="user" class="input-icon" style="width: 20px; height: 20px;"></i>
                        </div>
                    </div>
                    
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
                    
                    <div class="input-group">
                        <div class="input-wrapper">
                            <input 
                                type="password" 
                                name="password_confirmation" 
                                id="password_confirmation"
                                class="floating-input" 
                                placeholder="Confirm Password"
                                required
                            >
                            <label for="password_confirmation" class="floating-label">Confirm Password</label>
                            <i data-lucide="lock-keyhole" class="input-icon" style="width: 20px; height: 20px;"></i>
                            <button type="button" class="password-toggle" id="togglePasswordConfirm" aria-label="Toggle password confirmation visibility">
                                <i data-lucide="eye" style="width: 18px; height: 18px;"></i>
                            </button>
                        </div>
                    </div>
                    
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <div class="spinner"></div>
                        <div class="btn-content">
                            <i data-lucide="user-plus" style="width: 20px; height: 20px;"></i>
                            <span>Create Account</span>
                        </div>
                    </button>
                </form>
                
                <div class="divider">
                    <span class="divider-text">Already have an account?</span>
                </div>
                
                <!-- Login Link -->
                <div class="login-section">
                    <p class="login-text">Already registered?</p>
                    <a href="{{ route('login') }}" class="login-link">
                        <i data-lucide="log-in" style="width: 18px; height: 18px;"></i>
                        <span>Sign In</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Password toggle for password field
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
        
        // Password toggle for confirm password field
        const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
        const passwordConfirmInput = document.getElementById('password_confirmation');
        
        if (togglePasswordConfirm) {
            togglePasswordConfirm.addEventListener('click', function() {
                const type = passwordConfirmInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordConfirmInput.setAttribute('type', type);
                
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
        const registerForm = document.getElementById('registerForm');
        const submitBtn = document.getElementById('submitBtn');
        
        if (registerForm) {
            registerForm.addEventListener('submit', function() {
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
