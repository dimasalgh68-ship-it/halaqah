<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Halaqah') }} - Login</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Amiri:wght@400;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                font-family: 'Inter', sans-serif;
            }
            
            .auth-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(135deg, #0f766e 0%, #14b8a6 50%, #2dd4bf 100%);
                position: relative;
                overflow: hidden;
                padding: 2rem 1rem;
            }
            
            /* Animated Background Patterns */
            .auth-container::before {
                content: '';
                position: absolute;
                width: 600px;
                height: 600px;
                background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
                border-radius: 50%;
                top: -200px;
                right: -200px;
                animation: float 20s ease-in-out infinite;
            }
            
            .auth-container::after {
                content: '';
                position: absolute;
                width: 400px;
                height: 400px;
                background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
                border-radius: 50%;
                bottom: -100px;
                left: -100px;
                animation: float 15s ease-in-out infinite reverse;
            }
            
            @keyframes float {
                0%, 100% { transform: translate(0, 0) rotate(0deg); }
                33% { transform: translate(30px, -30px) rotate(120deg); }
                66% { transform: translate(-20px, 20px) rotate(240deg); }
            }
            
            /* Islamic Pattern Overlay */
            .pattern-overlay {
                position: absolute;
                inset: 0;
                background-image: 
                    repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255,255,255,.02) 35px, rgba(255,255,255,.02) 70px),
                    repeating-linear-gradient(-45deg, transparent, transparent 35px, rgba(255,255,255,.02) 35px, rgba(255,255,255,.02) 70px);
                pointer-events: none;
            }
            
            .auth-card {
                position: relative;
                width: 100%;
                max-width: 480px;
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(20px);
                border-radius: 24px;
                padding: 3rem 2.5rem;
                box-shadow: 
                    0 20px 60px rgba(0, 0, 0, 0.3),
                    0 0 0 1px rgba(255, 255, 255, 0.2) inset;
                animation: slideUp 0.6s ease-out;
                z-index: 10;
            }
            
            @keyframes slideUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .logo-container {
                text-align: center;
                margin-bottom: 2.5rem;
                animation: fadeIn 0.8s ease-out 0.2s both;
            }
            
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            
            .logo-text {
                font-family: 'Amiri', serif;
                font-size: 2.5rem;
                font-weight: 700;
                background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
                margin-bottom: 0.5rem;
                letter-spacing: 1px;
            }
            
            .logo-subtitle {
                color: #64748b;
                font-size: 0.95rem;
                font-weight: 500;
                letter-spacing: 0.5px;
            }
            
            .welcome-text {
                text-align: center;
                margin-bottom: 2rem;
            }
            
            .welcome-text h2 {
                font-size: 1.75rem;
                font-weight: 700;
                color: #1e293b;
                margin-bottom: 0.5rem;
            }
            
            .welcome-text p {
                color: #64748b;
                font-size: 0.95rem;
            }
            
            .form-group {
                margin-bottom: 1.5rem;
            }
            
            .form-label {
                display: block;
                font-size: 0.9rem;
                font-weight: 600;
                color: #334155;
                margin-bottom: 0.5rem;
                transition: color 0.3s ease;
            }
            
            .form-input {
                width: 100%;
                padding: 0.875rem 1rem;
                border: 2px solid #e2e8f0;
                border-radius: 12px;
                font-size: 0.95rem;
                color: #1e293b;
                background: #ffffff;
                transition: all 0.3s ease;
                outline: none;
            }
            
            .form-input:focus {
                border-color: #14b8a6;
                box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.1);
                transform: translateY(-1px);
            }
            
            .form-input::placeholder {
                color: #94a3b8;
            }
            
            .checkbox-container {
                display: flex;
                align-items: center;
                margin: 1.5rem 0;
            }
            
            .checkbox-input {
                width: 18px;
                height: 18px;
                border: 2px solid #cbd5e1;
                border-radius: 6px;
                margin-right: 0.75rem;
                cursor: pointer;
                transition: all 0.3s ease;
            }
            
            .checkbox-input:checked {
                background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
                border-color: #14b8a6;
            }
            
            .checkbox-label {
                font-size: 0.9rem;
                color: #475569;
                cursor: pointer;
                user-select: none;
            }
            
            .forgot-password {
                display: inline-block;
                color: #14b8a6;
                font-size: 0.9rem;
                font-weight: 500;
                text-decoration: none;
                transition: all 0.3s ease;
            }
            
            .forgot-password:hover {
                color: #0f766e;
                text-decoration: underline;
            }
            
            .submit-btn {
                width: 100%;
                padding: 1rem;
                background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
                color: white;
                border: none;
                border-radius: 12px;
                font-size: 1rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 4px 12px rgba(20, 184, 166, 0.3);
                margin-top: 1.5rem;
            }
            
            .submit-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(20, 184, 166, 0.4);
            }
            
            .submit-btn:active {
                transform: translateY(0);
            }
            
            .error-message {
                color: #ef4444;
                font-size: 0.85rem;
                margin-top: 0.5rem;
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }
            
            .success-message {
                background: #d1fae5;
                border: 1px solid #6ee7b7;
                color: #065f46;
                padding: 0.875rem 1rem;
                border-radius: 12px;
                margin-bottom: 1.5rem;
                font-size: 0.9rem;
                animation: slideDown 0.4s ease-out;
            }
            
            @keyframes slideDown {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .divider {
                display: flex;
                align-items: center;
                text-align: center;
                margin: 2rem 0;
                color: #94a3b8;
                font-size: 0.85rem;
            }
            
            .divider::before,
            .divider::after {
                content: '';
                flex: 1;
                border-bottom: 1px solid #e2e8f0;
            }
            
            .divider span {
                padding: 0 1rem;
            }
            
            .register-link {
                text-align: center;
                margin-top: 2rem;
                padding-top: 2rem;
                border-top: 1px solid #e2e8f0;
                color: #64748b;
                font-size: 0.95rem;
            }
            
            .register-link a {
                color: #14b8a6;
                font-weight: 600;
                text-decoration: none;
                transition: color 0.3s ease;
            }
            
            .register-link a:hover {
                color: #0f766e;
                text-decoration: underline;
            }
            
            @media (max-width: 640px) {
                .auth-card {
                    padding: 2rem 1.5rem;
                }
                
                .logo-text {
                    font-size: 2rem;
                }
                
                .welcome-text h2 {
                    font-size: 1.5rem;
                }
            }
        </style>
    </head>
    <body>
        <div class="auth-container">
            <div class="pattern-overlay"></div>
            
            <div class="auth-card">
                <div class="logo-container">
                    <div class="logo-text">حلقة</div>
                    <div class="logo-subtitle">HALAQAH SYSTEM</div>
                </div>
                
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
