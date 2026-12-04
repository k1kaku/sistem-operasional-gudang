<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pengelolaan Operasional Gudang</title>
    <style>
        :root {
            --primary: #406354;
            --primary-hover: #324f43;
            --bg-body: #eceee9;
            --text-dark: #1f2937;
            --text-muted: #64748b;
            --border-color: #d1d5db;
            --input-bg: #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--bg-body);
            color: var(--text-dark);
            padding: 24px;
        }

        /* ─── Screen Reader Only (Accessibility) ─── */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0;
        }

        /* ─── Main Floating Card ─── */
        .login-card {
            display: flex;
            width: 1060px;
            max-width: 95vw;
            min-height: 560px;
            border-radius: 22px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08), 0 4px 16px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 0, 0, 0.06);
        }

        /* ─── Left Section: Banner Artwork ─── */
        .login-banner {
            flex: 1.18;
            background-color: #e1e9de;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: stretch;
            justify-content: stretch;
        }

        .banner-art {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* ─── Right Section: Form Wrapper ─── */
        .login-form-wrapper {
            flex: 0.95;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 56px 54px;
        }

        .login-box {
            width: 100%;
            max-width: 380px;
        }

        /* Circular Logo Badge */
        .logo-badge {
            width: 86px;
            height: 86px;
            margin: 0 auto 34px auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-badge-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
            display: block;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 15px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 9px;
            letter-spacing: -0.01em;
        }

        .input-group {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-left {
            position: absolute;
            left: 16px;
            color: #9ca3af;
            pointer-events: none;
            display: flex;
            align-items: center;
        }

        .input-icon-left svg {
            width: 20px;
            height: 20px;
        }

        .input-icon-right {
            position: absolute;
            right: 16px;
            color: #9ca3af;
            cursor: pointer;
            background: none;
            border: none;
            display: flex;
            align-items: center;
            padding: 0;
            transition: color 0.15s;
        }

        .input-icon-right:hover {
            color: #4b5563;
        }

        .input-icon-right svg {
            width: 20px;
            height: 20px;
        }

        .input-control {
            width: 100%;
            padding: 14px 16px 14px 48px;
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            font-size: 15px;
            color: #1f2937;
            background-color: var(--input-bg);
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .input-control::placeholder {
            color: #9ca3af;
        }

        .input-control.has-right-icon {
            padding-right: 48px;
        }

        .input-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3.5px rgba(64, 99, 84, 0.15);
        }

        /* Login Button */
        .btn-login {
            width: 100%;
            padding: 15px;
            background-color: var(--primary);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            letter-spacing: 0.01em;
            transition: background-color 0.2s, transform 0.1s, box-shadow 0.2s;
            box-shadow: 0 4px 12px rgba(64, 99, 84, 0.2);
        }

        .btn-login:hover {
            background-color: var(--primary-hover);
            box-shadow: 0 6px 16px rgba(64, 99, 84, 0.3);
        }

        .btn-login:active {
            transform: translateY(1px);
        }

        /* Alerts & Errors */
        .error-message {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
            display: block;
            font-weight: 500;
        }

        .alert-error {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 22px;
            line-height: 1.4;
        }

        .alert-info {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 14px;
            margin-bottom: 22px;
            line-height: 1.4;
        }

        /* ─── Responsive for Tablet / Mobile ─── */
        @media (max-width: 860px) {
            body {
                padding: 0;
                background-color: #ffffff;
            }

            .login-card {
                flex-direction: column;
                width: 100%;
                max-width: 100%;
                min-height: 100vh;
                border-radius: 0;
                border: none;
                box-shadow: none;
            }

            .login-banner {
                flex: none;
                height: 280px;
            }

            .banner-art {
                object-position: center bottom;
            }

            .login-form-wrapper {
                padding: 40px 24px;
            }

            .login-box {
                max-width: 100%;
            }

            .logo-badge {
                width: 72px;
                height: 72px;
                margin-bottom: 26px;
            }
        }
    </style>
</head>
<body>

    <div class="login-card">
        <!-- Left Banner: Artwork seamlessly integrated -->
        <div class="login-banner">
            <h1 class="sr-only">Pengelolaan Operasional Gudang</h1>
            <img src="{{ asset('assets/images/login-left-full-hd.png') }}" alt="Pengelolaan Operasional Gudang" class="banner-art">
        </div>

        <!-- Right Form: Clean login inputs -->
        <div class="login-form-wrapper">
            <div class="login-box">
                <!-- Circular Warehouse Icon -->
                <div class="logo-badge">
                    <img src="{{ asset('assets/images/login-badge-circle.png') }}" alt="Logo Gudang" class="logo-badge-img">
                </div>

                @if(session('info'))
                    <div class="alert-info">
                        {{ session('info') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <!-- Username -->
                    <div class="form-group">
                        <label for="username">Username</label>
                        <div class="input-group">
                            <span class="input-icon-left">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            <input type="text" id="username" name="username" class="input-control" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus autocomplete="username">
                        </div>
                        @error('username')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-group">
                            <span class="input-icon-left">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </span>
                            <input type="password" id="password" name="password" class="input-control has-right-icon" placeholder="Masukkan password" required autocomplete="current-password">
                            <button type="button" id="togglePassword" class="input-icon-right" title="Tampilkan / Sembunyikan Password">
                                <svg id="eyeIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                    <line id="eyeSlash" x1="1" y1="1" x2="23" y2="23" stroke="currentColor" stroke-width="2"></line>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-login">Login</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const togglePasswordBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeSlash = document.getElementById('eyeSlash');

        togglePasswordBtn.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            eyeSlash.style.display = isPassword ? 'none' : 'block';
        });
    </script>
</body>
</html>
