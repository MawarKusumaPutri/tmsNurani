<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Guru - MTS NURUL AIMAN TANJUNGSARI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow: hidden;
        }
        .background-blur {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('{{ asset('image/foto_MTS/20251002_111603-fotor-20251022164553.png') }}');
            background-size: cover;
            background-position: center;
            filter: blur(8px);
            z-index: -1;
        }
        .background-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 0;
        }
        .content-wrapper {
            position: relative;
            z-index: 1;
            display: flex;
            height: 100vh;
            align-items: stretch;
        }
        .text-overlay {
            position: absolute;
            left: 8%;
            top: 50%;
            transform: translateY(-50%);
            color: white;
            font-size: 4.5rem;
            font-weight: 900;
            text-shadow: 3px 3px 8px rgba(0,0,0,0.8);
            z-index: 1;
            white-space: nowrap;
            letter-spacing: 3px;
            opacity: 0.9;
        }
        .login-panel {
            position: absolute;
            right: 0;
            background: #2E7D32;
            border-radius: 0;
            padding: 2.5rem;
            width: 35%;
            min-width: 400px;
            height: 100vh;
            box-shadow: -5px 0 15px rgba(0,0,0,0.3);
            z-index: 2;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }
        .mosque-icon {
            width: 55px;
            height: 55px;
            background: #7dd3fc;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .input-field {
            width: 100%;
            padding: 0.875rem;
            border-radius: 8px;
            border: none;
            background: white;
            color: #1f2937;
            margin-top: 0.5rem;
            font-size: 0.95rem;
            box-sizing: border-box;
        }
        .input-field::placeholder {
            color: #9ca3af;
        }
        .input-field:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(255,255,255,0.3);
        }
        .btn-login {
            width: 100%;
            padding: 0.875rem;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 1rem;
            transition: background 0.3s;
        }
        .btn-login:hover {
            background: #4CAF50;
        }
        .btn-login:active {
            background: #15803d;
        }
        .btn-forgot {
            width: 100%;
            padding: 0.875rem;
            background: transparent;
            color: white !important;
            border: 2px solid white;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s;
            text-decoration: none !important;
        }
        .btn-forgot:hover {
            background: rgba(255,255,255,0.15);
            color: white !important;
        }
        .password-wrapper {
            position: relative;
        }
        .eye-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6b7280;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }
        .eye-icon:hover {
            color: #374151;
        }
    </style>
</head>
<body>
    <div class="background-blur"></div>
    <div class="background-overlay"></div>
    
    <div class="content-wrapper">
        <div class="text-overlay">
            MENCIPTAKAN MASA DEPAN
        </div>
        
        <div class="login-panel">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1.25rem; position: relative;">
                <div class="mosque-icon">
                    <svg width="35" height="35" viewBox="0 0 24 24" fill="white" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7v2h1v11h2v-9h14v9h2V9h1V7L12 2zm0 2.18L19.82 9H4.18L12 4.18zM5 11h14v9H5v-9z"/>
                        <circle cx="12" cy="7" r="1" fill="white"/>
                    </svg>
                </div>
                <div style="flex: 1;">
                    <div style="color: white; font-size: 1.3rem; font-weight: bold; line-height: 1.2;">MTS NURUL AIMAN</div>
                    <div style="color: rgba(255,255,255,0.8); font-size: 0.95rem; line-height: 1.2;">TANJUNGSARI</div>
                </div>
                <div style="cursor: pointer; color: white; font-size: 1.5rem; font-weight: 300; line-height: 1;">&times;</div>
            </div>
            
            <div style="color: white; font-size: 0.875rem; margin-bottom: 1.5rem; opacity: 0.95; font-weight: 400;">
                BERIMAN • BERKARAKTER • BERILMU
            </div>
            
            <div style="color: white; font-size: 1.75rem; font-weight: bold; margin-bottom: 0.5rem; letter-spacing: 0.5px;">
                LOGIN GURU
            </div>
            
            <div style="color: white; font-size: 0.875rem; margin-bottom: 1.75rem; opacity: 0.95; font-weight: 300;">
                Single Account, Single Sign On login
            </div>
            
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <div style="margin-bottom: 1.25rem;">
                    <label style="color: white; font-size: 0.95rem; display: block; margin-bottom: 0.5rem; font-weight: 500;">Username</label>
                    <input 
                        type="email" 
                        name="email" 
                        class="input-field" 
                        placeholder="Masukkan email"
                        required
                        autocomplete="email"
                        value="{{ old('email') }}"
                    >
                    @error('email')
                        <div style="color: #fef2f2; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</div>
                    @enderror
                </div>
                
                <div style="margin-bottom: 1.25rem;">
                    <label style="color: white; font-size: 0.95rem; display: block; margin-bottom: 0.5rem; font-weight: 500;">Password</label>
                    <div class="password-wrapper">
                        <input 
                            type="password" 
                            name="password" 
                            id="password"
                            class="input-field" 
                            placeholder="Masukkan password"
                            required
                            autocomplete="current-password"
                        >
                        <span class="eye-icon" onclick="togglePassword()" role="button" tabindex="0">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </span>
                    </div>
                    @error('password')
                        <div style="color: #fef2f2; font-size: 0.8rem; margin-top: 0.25rem;">{{ $message }}</div>
                    @enderror
                </div>
                
                <button type="submit" class="btn-login">
                    Login
                </button>
                
                <a href="{{ route('password.request') }}" class="btn-forgot" style="text-decoration: none; display: inline-block;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="#fbbf24" stroke="#fbbf24" stroke-width="2" xmlns="http://www.w3.org/2000/svg">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    Lupa password?
                </a>
                
                <div style="color: white; font-size: 0.8rem; margin-top: 1.75rem; text-align: center; opacity: 0.95; line-height: 1.5;">
                    Akun sudah tersedia, silakan login dengan kredensial yang diberikan
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.querySelector('.eye-icon svg');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = `
                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                    <line x1="1" y1="1" x2="23" y2="23"></line>
                `;
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = `
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                `;
            }
        }
    </script>
</body>
</html>

