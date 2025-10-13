@php
    $customizerHidden = 'customizer-hide';
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Login')

{{-- @section('vendor-style')
    @vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'])
    @vite(['resources/assets/vendor/libs/@form-validation/form-validation.scss'])
    @vite(['resources/assets/vendor/libs/spinkit/spinkit.scss']) 
@endsection --}}

@section('page-style')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    @vite(['resources/assets/vendor/fonts/fontawesome.scss'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            /* Corporate Blue */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
            color: #fff;
        }


        body::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.05) 0%, transparent 50%);
            pointer-events: none;
        }


        body::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            opacity: 0.25;
        }

        .login-wrapper {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            max-width: 1300px;
            width: 100%;
            gap: 40px;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .illustration-section {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .illustration-section img {
            max-width: 100%;
            height: auto;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        .login-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            padding: 50px 45px;
            max-width: 500px;
            width: 100%;
            margin-left: auto;
        }

        .logo {
            text-align: center;
            margin-bottom: 35px;
        }

        .logo-img {
            max-width: 220px;
            margin-bottom: 5px;
        }

        .tagline {
            color: #0078d4;
            font-size: 13px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .login-header h2 {
            color: #0078d4;
            font-size: 26px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .login-header p {
            color: #333;
            font-size: 14px;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            color: #333;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 13px 45px 13px 15px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
            color: #333;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #0078d4;
            box-shadow: 0 0 0 3px rgba(0, 120, 212, 0.1);
        }

        .eye-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6b7280;
            font-size: 18px;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .remember {
            display: flex;
            align-items: center;
            font-size: 14px;
            color: #333;
        }

        .remember input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 8px;
            cursor: pointer;
            accent-color: #0078d4;
        }

        .forgot-link {
            color: #0078d4;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .forgot-link:hover {
            color: #005a9e;
            text-decoration: underline;
        }

        .sign-in-btn {
            width: 100%;
            padding: 14px;
            background: #0078d4;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .sign-in-btn:hover {
            background: #005a9e;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 120, 212, 0.3);
        }

        .sign-in-btn:active {
            transform: translateY(0);
        }

        .company-info {
            text-align: center;
            margin-top: 35px;
            padding-top: 25px;
            border-top: 1px solid #e5e7eb;
        }

        .company-name {
            font-size: 15px;
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
        }

        .contact-info {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.8;
            margin-bottom: 8px;
        }

        .contact-info strong {
            color: #333;
            font-weight: 600;
        }

        .contact-info a {
            color: #0078d4;
            text-decoration: none;
        }

        .contact-info a:hover {
            text-decoration: underline;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin: 18px 0;
        }

        .social-icon {
            width: 36px;
            height: 36px;
            background: #f3f4f6;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 18px;
        }

        .social-icon:hover {
            background: #0078d4;
            color: white;
            transform: translateY(-2px);
        }

        .youtube {
            color: #ff0000;
        }

        .instagram {
            color: #e1306c;
        }

        .whatsapp {
            color: #25d366;
        }

        .facebook {
            color: #1877f2;
        }

        .badge {
            display: inline-block;
            margin-top: 10px;
        }

        .badge img {
            height: 45px;
        }

        .copyright {
            text-align: center;
            color: #9ca3af;
            font-size: 12px;
            margin-top: 15px;
        }

        @media (max-width: 1024px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 500px;
            }

            .illustration-section {
                display: none;
            }

            .login-card {
                margin: 0 auto;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }

            .login-card {
                padding: 40px 30px;
                border-radius: 20px;
            }

            .login-header h2 {
                font-size: 24px;
            }

            .login-header p {
                font-size: 13px;
            }

            .logo-img {
                max-width: 180px;
            }

            .contact-info {
                font-size: 12px;
            }

            .social-icons {
                gap: 10px;
            }

            .social-icon {
                width: 32px;
                height: 32px;
                font-size: 16px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            .login-card {
                padding: 30px 20px;
                border-radius: 16px;
            }

            .login-header h2 {
                font-size: 22px;
            }

            .logo div {
                font-size: 30px;
            }

            .tagline {
                font-size: 12px;
            }

            input[type="text"],
            input[type="password"] {
                padding: 12px 40px 12px 12px;
                font-size: 14px;
            }

            label {
                font-size: 13px;
            }

            .sign-in-btn {
                padding: 13px;
                font-size: 15px;
            }

            .remember-forgot {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }

            .company-name {
                font-size: 14px;
            }

            .contact-info {
                font-size: 11px;
                line-height: 1.6;
            }

            .social-icon {
                width: 30px;
                height: 30px;
                font-size: 14px;
            }

            .badge img {
                height: 40px;
            }
        }

        @media (max-width: 360px) {
            .login-card {
                padding: 25px 15px;
            }

            .login-header h2 {
                font-size: 20px;
            }

            .form-group {
                margin-bottom: 18px;
            }
        }
    </style>
@endsection

@section('vendor-script')
    @vite(['resources/assets/vendor/libs/@form-validation/popular.js', 'resources/assets/vendor/libs/@form-validation/bootstrap5.js', 'resources/assets/vendor/libs/@form-validation/auto-focus.js', 'resources/assets/vendor/libs/sweetalert2/sweetalert2.js'])
@endsection

@section('page-script')
    @vite(['resources/js/auth/login.js'])
@endsection

{{-- @section('content')
    <div class="login-wrapper">
        <div class="illustration-section">
            <svg width="600" height="600" viewBox="0 0 600 600" xmlns="http://www.w3.org/2000/svg">
                <!-- Isometric Illustration -->
                <defs>
                    <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#4F46E5;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#7C3AED;stop-opacity:1" />
                    </linearGradient>
                </defs>

                <!-- Desktop Monitor -->
                <rect x="180" y="200" width="240" height="160" fill="#1e293b" rx="8" />
                <rect x="190" y="210" width="220" height="130" fill="#ef4444" rx="4" />
                <rect x="195" y="215" width="210" height="40" fill="white" opacity="0.9" />
                <circle cx="250" cy="370" r="8" fill="#64748b" />
                <rect x="230" y="378" width="40" height="30" fill="#475569" />

                <!-- Laptop -->
                <polygon points="120,350 180,380 240,350 180,320" fill="#1e293b" />
                <polygon points="180,320 240,350 240,380 180,410" fill="#fbbf24" />
                <rect x="185" y="340" width="50" height="30" fill="#fef3c7" opacity="0.8" />

                <!-- Mobile Phone -->
                <rect x="480" y="220" width="80" height="140" fill="#0ea5e9" rx="8" />
                <rect x="488" y="230" width="64" height="110" fill="#67e8f9" rx="4" />
                <circle cx="520" cy="355" r="6" fill="#0c4a6e" />

                <!-- Tablet -->
                <rect x="420" y="420" width="120" height="90" fill="#0f172a" rx="6" />
                <rect x="428" y="428" width="104" height="74" fill="#22c55e" rx="3" />

                <!-- Credit Card -->
                <rect x="80" y="420" width="100" height="60" fill="#0ea5e9" rx="6" />
                <rect x="85" y="445" width="30" height="20" fill="#fbbf24" rx="2" />

                <!-- Money Stack -->
                <ellipse cx="180" cy="220" rx="40" ry="15" fill="#fbbf24" />
                <rect x="140" y="180" width="80" height="40" fill="#fbbf24" />
                <ellipse cx="180" cy="180" rx="40" ry="15" fill="#fde047" />

                <!-- Coins -->
                <circle cx="460" cy="180" r="30" fill="#fbbf24" />
                <text x="460" y="190" text-anchor="middle" fill="#78350f" font-size="24" font-weight="bold">&#8377;</text>

                <!-- Building -->
                <rect x="320" y="100" width="80" height="120" fill="#e0e7ff" />
                <rect x="328" y="110" width="12" height="16" fill="#4338ca" />
                <rect x="348" y="110" width="12" height="16" fill="#4338ca" />
                <rect x="368" y="110" width="12" height="16" fill="#4338ca" />
                <rect x="388" y="110" width="12" height="16" fill="#4338ca" />
                <rect x="328" y="135" width="12" height="16" fill="#4338ca" />
                <rect x="348" y="135" width="12" height="16" fill="#4338ca" />
                <rect x="368" y="135" width="12" height="16" fill="#4338ca" />
                <rect x="388" y="135" width="12" height="16" fill="#4338ca" />
                <text x="360" y="180" text-anchor="middle" fill="#4338ca" font-size="20">&#8377;</text>

                <!-- Dollar Signs -->
                <text x="120" y="180" fill="#0ea5e9" font-size="24" opacity="0.6">&#8377;</text>
                <text x="480" y="400" fill="#0ea5e9" font-size="20" opacity="0.6">&#8377;</text>
                <text x="280" y="420" fill="#22c55e" font-size="20" opacity="0.6">&#8377;</text>

                <!-- Chart/Graph -->
                <rect x="80" y="280" width="90" height="60" fill="#fef3c7" rx="4" />
                <polyline points="90,320 110,300 125,310 140,290 160,305" fill="none" stroke="#ef4444"
                    stroke-width="3" />
                <rect x="90" y="325" width="8" height="10" fill="#3b82f6" />
                <rect x="105" y="318" width="8" height="17" fill="#3b82f6" />
                <rect x="120" y="315" width="8" height="20" fill="#3b82f6" />
                <rect x="135" y="310" width="8" height="25" fill="#3b82f6" />

                <!-- Bar Chart on tablet -->
                <rect x="520" y="500" width="60" height="80" fill="#f0fdfa" rx="4" />
                <rect x="528" y="550" width="10" height="22" fill="#14b8a6" />
                <rect x="543" y="540" width="10" height="32" fill="#14b8a6" />
                <rect x="558" y="535" width="10" height="37" fill="#14b8a6" />

                <!-- Pie Chart -->
                <circle cx="290" cy="510" r="35" fill="#fef3c7" />
                <path d="M 290 510 L 290 475 A 35 35 0 0 1 320 495 Z" fill="#ef4444" />
                <path d="M 290 510 L 320 495 A 35 35 0 0 1 305 540 Z" fill="#3b82f6" />
                <path d="M 290 510 L 305 540 A 35 35 0 0 1 260 520 Z" fill="#22c55e" />

                <!-- Piggy Bank -->
                <ellipse cx="380" cy="530" rx="45" ry="35" fill="#fca5a5" />
                <ellipse cx="380" cy="520" rx="48" ry="38" fill="#ef4444" />
                <rect x="375" y="505" width="18" height="8" fill="#7f1d1d" rx="4" />
                <circle cx="365" cy="515" r="3" fill="#450a0a" />

                <!-- Document/Invoice -->
                <rect x="140" y="490" width="70" height="90" fill="white" rx="4" />
                <rect x="150" y="505" width="50" height="6" fill="#d1d5db" rx="2" />
                <rect x="150" y="520" width="50" height="6" fill="#d1d5db" rx="2" />
                <rect x="150" y="535" width="35" height="6" fill="#d1d5db" rx="2" />
                <rect x="150" y="555" width="50" height="6" fill="#ef4444" rx="2" />
            </svg>
        </div>

        <div class="login-card">
            <div class="logo">
                <div
                    style="font-size: 36px; font-weight: 700; margin-bottom: 5px; display: inline-flex; align-items: center;">
                    <span
                        style="color: #0078d4; background: linear-gradient(45deg, #0078d4, #00b7eb); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-shadow: 2px 2px 4px rgba(0, 120, 212, 0.3); font-family: 'Arial Black', sans-serif; letter-spacing: 1px;">M</span>
                    <span style="color: #333;">book</span>
                </div>
                <div class="tagline">Value Tracked, Wealth Built</div>
            </div>

            <div class="login-header">
                <h2>Sign in to account</h2>
                <p>Enter your Email or Username & Password to Login</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="formAuthentication" class="mb-4" method="post" action="{{ route('login.request') }}">
                @csrf

                <div class="form-group form-control-validation">
                    <label for="username">User Name / Email</label>
                    <div class="input-group mb-5">
                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                        <input type="text" id="user_name" placeholder="Enter Username or Email" value=""
                            autocomplete="off" name="email" class="form-control" required>
                    </div>

                    <label for="username">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-key"></i></span>
                        <input type="password" id="password" name="password"
                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                            aria-describedby="password" class="form-control" required>
                    </div>
                    <div id="caps-warning" style="color: red; display: none; font-size: 14px; margin-top: 3px;">
                        ⚠ Caps Lock is ON
                    </div>
                    <button type="submit" class="sign-in-btn mt-5">Sign In</button>
            </form>
            <div class="company-info">
                <div class="company-name">Shree Mahakali Software Private Limited</div>

                <div class="contact-info">
                    <strong>Email us on</strong> <a href="mailto:contact@sm-software.in">contact@sm-software.in</a>
                </div>

                <div class="copyright">
                    Copyright © 2025 <a href="https://www.sm-software.in/" target="_blank"><u>Shri Mahakali Software Pvt.
                            Ltd.</u></a> All Rights Reserved.
                </div>
            </div>
        </div>
    </div>

    <!-- ===== Loader Overlay (Hidden by default) ===== -->
    <div id="loader-overlay"
        style="
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(8px);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    ">
        <div style="text-align:center;">
            <!-- Your ERP-style logo -->
            <div style="font-size: 42px; font-weight: 700; margin-bottom: 15px;">
                <span
                    style="color:#0078d4; background:linear-gradient(45deg, #0078d4, #00b7eb);
                    -webkit-background-clip:text; -webkit-text-fill-color:transparent;
                    text-shadow:2px 2px 4px rgba(0,120,212,0.3);
                    font-family:'Arial Black',sans-serif;">M</span><span
                    style="color:#333;">book</span>
            </div>
            
            <!-- Spinner -->
            <div class="spinner-border text-primary" style="width:3rem;height:3rem;margin-bottom:20px;" role="status"></div>
            
            <!-- Percentage Display -->
            <div style="margin-bottom:10px;">
                <span id="loader-percentage" style="font-size:32px;font-weight:700;color:#0078d4;">0%</span>
            </div>
            
            <p style="color:#333;font-size:16px;font-weight:500;">Signing in...</p>
        </div>
    </div>

    <script>
        const form = document.getElementById('formAuthentication');
        const loader = document.getElementById('loader-overlay');
        const percentageElement = document.getElementById('loader-percentage');
        const loadingText = loader.querySelector('p');
        let percentageInterval;

        // ========================================
        // CHOOSE YOUR OPTION HERE (1, 2, or 3)
        // ========================================
        const LOADER_OPTION = 1; // Change this to 1, 2, or 3
        
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent immediate form submission
            
            // Show loader on submit
            loader.style.display = 'flex';
            
            // Disable submit button to prevent double-click
            const submitBtn = this.querySelector('.sign-in-btn');
            submitBtn.disabled = true;
            
            // Reset loading text
            loadingText.textContent = 'Signing in...';
            
            // Start percentage animation
            let percentage = 0;
            let pulseDirection = 1; // For Option 3
            let canSubmit = false; // Flag to control form submission
            percentageElement.textContent = '0%';
            
            percentageInterval = setInterval(() => {
                // OPTION 1: Cap at 99% (Never show 100%)
                if (LOADER_OPTION === 1) {
                    if (percentage < 99) {
                        if (percentage < 40) {
                            percentage += Math.random() * 12 + 8; // 8-20% increments (faster)
                        } else if (percentage < 70) {
                            percentage += Math.random() * 6 + 4; // 4-10% increments
                        } else if (percentage < 90) {
                            percentage += Math.random() * 3 + 2; // 2-5% increments
                        } else {
                            percentage += Math.random() * 2 + 1; // 1-3% increments
                        }
                        if (percentage >= 99) {
                            percentage = 99;
                            canSubmit = true; // Allow submission at 99%
                        }
                        percentageElement.textContent = Math.floor(percentage) + '%';
                    }
                }
                
                // OPTION 2: Show 100% for 0.5s then change text
                else if (LOADER_OPTION === 2) {
                    if (percentage < 100) {
                        if (percentage < 40) {
                            percentage += Math.random() * 12 + 8;
                        } else if (percentage < 70) {
                            percentage += Math.random() * 6 + 4;
                        } else if (percentage < 90) {
                            percentage += Math.random() * 3 + 2;
                        } else {
                            percentage += Math.random() * 2 + 1;
                        }
                        if (percentage >= 100) {
                            percentage = 100;
                            percentageElement.textContent = '100%';
                            
                            // Wait 500ms at 100% then change text and allow submit
                            setTimeout(() => {
                                loadingText.textContent = 'Almost there...';
                                loadingText.style.color = '#0078d4';
                                loadingText.style.fontWeight = '600';
                                canSubmit = true;
                            }, 500);
                        } else {
                            percentageElement.textContent = Math.floor(percentage) + '%';
                        }
                    }
                }
                
                // OPTION 3: Pulsing effect 95% → 99% → 95%
                else if (LOADER_OPTION === 3) {
                    if (percentage < 95) {
                        // Initial climb to 95%
                        if (percentage < 40) {
                            percentage += Math.random() * 12 + 8;
                        } else if (percentage < 70) {
                            percentage += Math.random() * 6 + 4;
                        } else {
                            percentage += Math.random() * 3 + 2;
                        }
                        if (percentage >= 95) {
                            percentage = 95;
                            canSubmit = true; // Allow submission once 95% is reached
                        }
                    } else {
                        // Pulsing between 95-99%
                        if (pulseDirection === 1) {
                            percentage += 0.8;
                            if (percentage >= 99) {
                                pulseDirection = -1;
                                percentage = 99;
                            }
                        } else {
                            percentage -= 0.8;
                            if (percentage <= 95) {
                                pulseDirection = 1;
                                percentage = 95;
                            }
                        }
                    }
                    percentageElement.textContent = Math.floor(percentage) + '%';
                }
            }, 100); // Faster interval (100ms instead of 200ms) for smoother animation
            
            // Check every 100ms if we can submit the form
            const submitChecker = setInterval(() => {
                if (canSubmit) {
                    clearInterval(submitChecker);
                    clearInterval(percentageInterval);
                    // Submit form after reaching target percentage
                    form.submit();
                }
            }, 100);
        });

        // Hide loader if page loads with errors
        window.addEventListener('load', () => {
            @if ($errors->any() || session('error'))
                loader.style.display = 'none';
                const submitBtn = document.querySelector('.sign-in-btn');
                if (submitBtn) submitBtn.disabled = false;
                if (percentageInterval) clearInterval(percentageInterval);
            @endif
        });
    </script>
@endsection --}}

@section('content')
    <div class="login-wrapper">
        <div class="illustration-section">
            <svg width="600" height="600" viewBox="0 0 600 600" xmlns="http://www.w3.org/2000/svg">
                <!-- Isometric Illustration -->
                <defs>
                    <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#4F46E5;stop-opacity:1" />
                        <stop offset="100%" style="stop-color:#7C3AED;stop-opacity:1" />
                    </linearGradient>
                </defs>

                <!-- Desktop Monitor -->
                <rect x="180" y="200" width="240" height="160" fill="#1e293b" rx="8" />
                <rect x="190" y="210" width="220" height="130" fill="#ef4444" rx="4" />
                <rect x="195" y="215" width="210" height="40" fill="white" opacity="0.9" />
                <circle cx="250" cy="370" r="8" fill="#64748b" />
                <rect x="230" y="378" width="40" height="30" fill="#475569" />

                <!-- Laptop -->
                <polygon points="120,350 180,380 240,350 180,320" fill="#1e293b" />
                <polygon points="180,320 240,350 240,380 180,410" fill="#fbbf24" />
                <rect x="185" y="340" width="50" height="30" fill="#fef3c7" opacity="0.8" />

                <!-- Mobile Phone -->
                <rect x="480" y="220" width="80" height="140" fill="#0ea5e9" rx="8" />
                <rect x="488" y="230" width="64" height="110" fill="#67e8f9" rx="4" />
                <circle cx="520" cy="355" r="6" fill="#0c4a6e" />

                <!-- Tablet -->
                <rect x="420" y="420" width="120" height="90" fill="#0f172a" rx="6" />
                <rect x="428" y="428" width="104" height="74" fill="#22c55e" rx="3" />

                <!-- Credit Card -->
                <rect x="80" y="420" width="100" height="60" fill="#0ea5e9" rx="6" />
                <rect x="85" y="445" width="30" height="20" fill="#fbbf24" rx="2" />

                <!-- Money Stack -->
                <ellipse cx="180" cy="220" rx="40" ry="15" fill="#fbbf24" />
                <rect x="140" y="180" width="80" height="40" fill="#fbbf24" />
                <ellipse cx="180" cy="180" rx="40" ry="15" fill="#fde047" />

                <!-- Coins -->
                <circle cx="460" cy="180" r="30" fill="#fbbf24" />
                <text x="460" y="190" text-anchor="middle" fill="#78350f" font-size="24" font-weight="bold">&#8377;</text>

                <!-- Building -->
                <rect x="320" y="100" width="80" height="120" fill="#e0e7ff" />
                <rect x="328" y="110" width="12" height="16" fill="#4338ca" />
                <rect x="348" y="110" width="12" height="16" fill="#4338ca" />
                <rect x="368" y="110" width="12" height="16" fill="#4338ca" />
                <rect x="388" y="110" width="12" height="16" fill="#4338ca" />
                <rect x="328" y="135" width="12" height="16" fill="#4338ca" />
                <rect x="348" y="135" width="12" height="16" fill="#4338ca" />
                <rect x="368" y="135" width="12" height="16" fill="#4338ca" />
                <rect x="388" y="135" width="12" height="16" fill="#4338ca" />
                <text x="360" y="180" text-anchor="middle" fill="#4338ca" font-size="20">&#8377;</text>

                <!-- Dollar Signs -->
                <text x="120" y="180" fill="#0ea5e9" font-size="24" opacity="0.6">&#8377;</text>
                <text x="480" y="400" fill="#0ea5e9" font-size="20" opacity="0.6">&#8377;</text>
                <text x="280" y="420" fill="#22c55e" font-size="20" opacity="0.6">&#8377;</text>

                <!-- Chart/Graph -->
                <rect x="80" y="280" width="90" height="60" fill="#fef3c7" rx="4" />
                <polyline points="90,320 110,300 125,310 140,290 160,305" fill="none" stroke="#ef4444"
                    stroke-width="3" />
                <rect x="90" y="325" width="8" height="10" fill="#3b82f6" />
                <rect x="105" y="318" width="8" height="17" fill="#3b82f6" />
                <rect x="120" y="315" width="8" height="20" fill="#3b82f6" />
                <rect x="135" y="310" width="8" height="25" fill="#3b82f6" />

                <!-- Bar Chart on tablet -->
                <rect x="520" y="500" width="60" height="80" fill="#f0fdfa" rx="4" />
                <rect x="528" y="550" width="10" height="22" fill="#14b8a6" />
                <rect x="543" y="540" width="10" height="32" fill="#14b8a6" />
                <rect x="558" y="535" width="10" height="37" fill="#14b8a6" />

                <!-- Pie Chart -->
                <circle cx="290" cy="510" r="35" fill="#fef3c7" />
                <path d="M 290 510 L 290 475 A 35 35 0 0 1 320 495 Z" fill="#ef4444" />
                <path d="M 290 510 L 320 495 A 35 35 0 0 1 305 540 Z" fill="#3b82f6" />
                <path d="M 290 510 L 305 540 A 35 35 0 0 1 260 520 Z" fill="#22c55e" />

                <!-- Piggy Bank -->
                <ellipse cx="380" cy="530" rx="45" ry="35" fill="#fca5a5" />
                <ellipse cx="380" cy="520" rx="48" ry="38" fill="#ef4444" />
                <rect x="375" y="505" width="18" height="8" fill="#7f1d1d" rx="4" />
                <circle cx="365" cy="515" r="3" fill="#450a0a" />

                <!-- Document/Invoice -->
                <rect x="140" y="490" width="70" height="90" fill="white" rx="4" />
                <rect x="150" y="505" width="50" height="6" fill="#d1d5db" rx="2" />
                <rect x="150" y="520" width="50" height="6" fill="#d1d5db" rx="2" />
                <rect x="150" y="535" width="35" height="6" fill="#d1d5db" rx="2" />
                <rect x="150" y="555" width="50" height="6" fill="#ef4444" rx="2" />
            </svg>
        </div>

        <div class="login-card">
            <div class="logo">
                <div
                    style="font-size: 36px; font-weight: 700; margin-bottom: 5px; display: inline-flex; align-items: center;">
                    <span
                        style="color: #0078d4; background: linear-gradient(45deg, #0078d4, #00b7eb); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-shadow: 2px 2px 4px rgba(0, 120, 212, 0.3); font-family: 'Arial Black', sans-serif; letter-spacing: 1px;">M</span>
                    <span style="color: #333;">ERP</span>
                </div>
                <div class="tagline">Value Tracked, Wealth Built</div>
            </div>

            <div class="login-header">
                <h2>Sign in to account</h2>
                <p>Enter your Email or Username & Password to Login</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="formAuthentication" class="mb-4" method="post" action="{{ route('login.request') }}">
                @csrf

                <div class="form-group form-control-validation">
                    <label for="username">User Name / Email</label>
                    <div class="input-group mb-5">
                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                        <input type="text" id="user_name" placeholder="Enter Username or Email" value=""
                            autocomplete="off" name="email" class="form-control" required>
                    </div>

                    <label for="username">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa fa-key"></i></span>
                        <input type="password" id="password" name="password"
                            placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                            aria-describedby="password" class="form-control" required>
                    </div>
                    <div id="caps-warning" style="color: red; display: none; font-size: 14px; margin-top: 3px;">
                        ⚠ Caps Lock is ON
                    </div>
                    <button type="submit" class="sign-in-btn mt-5">Sign In</button>
            </form>
            <div class="company-info">
                <div class="company-name">Shree Mahakali Software Private Limited</div>

                <div class="contact-info">
                    <strong>Email us on</strong> <a href="mailto:contact@sm-software.in">contact@sm-software.in</a>
                </div>

                <div class="copyright">
                    Copyright © 2025 <a href="https://www.sm-software.in/" target="_blank"><u>Shri Mahakali Software Pvt.
                            Ltd.</u></a> All Rights Reserved.
                </div>
            </div>
        </div>
    </div>

    <!-- ===== Loader Overlay (Hidden by default) ===== -->
    <div id="loader-overlay"
        style="
        display: none;
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(255,255,255,0.95);
        backdrop-filter: blur(8px);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    ">
        <div style="text-align:center;">
            <!-- Your ERP-style logo -->
            <div style="font-size: 42px; font-weight: 700; margin-bottom: 15px;">
                <span
                    style="color:#0078d4; background:linear-gradient(45deg, #0078d4, #00b7eb);
                    -webkit-background-clip:text; -webkit-text-fill-color:transparent;
                    text-shadow:2px 2px 4px rgba(0,120,212,0.3);
                    font-family:'Arial Black',sans-serif;">M</span><span
                    style="color:#333;">ERP</span>
                    
            </div>
            
            <!-- Spinner -->
            <div class="spinner-border text-primary" style="width:3rem;height:3rem;margin-bottom:20px;" role="status"></div>
            
            <!-- Percentage Display -->
            <div style="margin-bottom:10px;">
                <span id="loader-percentage" style="font-size:32px;font-weight:700;color:#0078d4;">0%</span>
            </div>
            
            <p style="color:#333;font-size:16px;font-weight:500;">Signing in...</p>
        </div>
    </div>

    <script>
        const form = document.getElementById('formAuthentication');
        const loader = document.getElementById('loader-overlay');
        const percentageElement = document.getElementById('loader-percentage');
        const loadingText = loader.querySelector('p');
        let percentageInterval;

        // ========================================
        // CHOOSE YOUR OPTION HERE (1, 2, or 3)
        // ========================================
        const LOADER_OPTION = 1; // Change this to 1, 2, or 3
        
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent immediate form submission
            
            // Show loader on submit
            loader.style.display = 'flex';
            
            // Disable submit button to prevent double-click
            const submitBtn = this.querySelector('.sign-in-btn');
            submitBtn.disabled = true;
            
            // Reset loading text
            loadingText.textContent = 'Signing in...';
            
            // Start percentage animation
            let percentage = 0;
            let pulseDirection = 1; // For Option 3
            let canSubmit = false; // Flag to control form submission
            percentageElement.textContent = '0%';
            
            percentageInterval = setInterval(() => {
                // OPTION 1: Cap at 99% (Never show 100%)
                if (LOADER_OPTION === 1) {
                    if (percentage < 99) {
                        if (percentage < 40) {
                            percentage += Math.random() * 12 + 8; // 8-20% increments (faster)
                        } else if (percentage < 70) {
                            percentage += Math.random() * 6 + 4; // 4-10% increments
                        } else if (percentage < 90) {
                            percentage += Math.random() * 3 + 2; // 2-5% increments
                        } else {
                            percentage += Math.random() * 2 + 1; // 1-3% increments
                        }
                        if (percentage >= 99) {
                            percentage = 99;
                            canSubmit = true; // Allow submission at 99%
                        }
                        percentageElement.textContent = Math.floor(percentage) + '%';
                    }
                }
                
                // OPTION 2: Show 100% for 0.5s then change text
                else if (LOADER_OPTION === 2) {
                    if (percentage < 100) {
                        if (percentage < 40) {
                            percentage += Math.random() * 12 + 8;
                        } else if (percentage < 70) {
                            percentage += Math.random() * 6 + 4;
                        } else if (percentage < 90) {
                            percentage += Math.random() * 3 + 2;
                        } else {
                            percentage += Math.random() * 2 + 1;
                        }
                        if (percentage >= 100) {
                            percentage = 100;
                            percentageElement.textContent = '100%';
                            
                            // Wait 500ms at 100% then change text and allow submit
                            setTimeout(() => {
                                loadingText.textContent = 'Almost there...';
                                loadingText.style.color = '#0078d4';
                                loadingText.style.fontWeight = '600';
                                canSubmit = true;
                            }, 500);
                        } else {
                            percentageElement.textContent = Math.floor(percentage) + '%';
                        }
                    }
                }
                
                // OPTION 3: Pulsing effect 95% → 99% → 95%
                else if (LOADER_OPTION === 3) {
                    if (percentage < 95) {
                        // Initial climb to 95%
                        if (percentage < 40) {
                            percentage += Math.random() * 12 + 8;
                        } else if (percentage < 70) {
                            percentage += Math.random() * 6 + 4;
                        } else {
                            percentage += Math.random() * 3 + 2;
                        }
                        if (percentage >= 95) {
                            percentage = 95;
                            canSubmit = true; // Allow submission once 95% is reached
                        }
                    } else {
                        // Pulsing between 95-99%
                        if (pulseDirection === 1) {
                            percentage += 0.8;
                            if (percentage >= 99) {
                                pulseDirection = -1;
                                percentage = 99;
                            }
                        } else {
                            percentage -= 0.8;
                            if (percentage <= 95) {
                                pulseDirection = 1;
                                percentage = 95;
                            }
                        }
                    }
                    percentageElement.textContent = Math.floor(percentage) + '%';
                }
            }, 100); // Faster interval (100ms instead of 200ms) for smoother animation
            
            // Check every 100ms if we can submit the form
            const submitChecker = setInterval(() => {
                if (canSubmit) {
                    clearInterval(submitChecker);
                    // DON'T clear percentageInterval - let it continue
                    // Submit form - loader will stay visible until new page loads
                    form.submit();
                }
            }, 100);
        });

        // CRITICAL: Loader stays visible during page unload (covers white screen)
        // This prevents the white flash between form submit and new page load
        window.addEventListener('beforeunload', function() {
            // Keep loader visible during navigation
            if (loader.style.display === 'flex') {
                loadingText.textContent = 'Loading Company List...';
            }
        });

        // Hide loader if page loads with errors
        window.addEventListener('load', () => {
            @if ($errors->any() || session('error'))
                loader.style.display = 'none';
                const submitBtn = document.querySelector('.sign-in-btn');
                if (submitBtn) submitBtn.disabled = false;
                if (percentageInterval) clearInterval(percentageInterval);
            @endif
        });
    </script>
@endsection