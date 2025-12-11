<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - MTS NURUL AIMAN TANJUNGSARI</title>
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
        .forgot-password-panel {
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
        .btn-submit {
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
        .btn-submit:hover {
            background: #45a049;
        }
        .btn-back {
            width: 100%;
            padding: 0.875rem;
            background: transparent;
            color: white;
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
            text-decoration: none;
        }
        .btn-back:hover {
            background: rgba(255,255,255,0.15);
        }
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        .alert-success {
            background: rgba(76, 175, 80, 0.2);
            border: 1px solid #4CAF50;
            color: white;
        }
        .alert-error {
            background: rgba(244, 67, 54, 0.2);
            border: 1px solid #f44336;
            color: white;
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
        
        <div class="forgot-password-panel">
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
                <a href="{{ route('login') }}" style="cursor: pointer; color: white; font-size: 1.5rem; font-weight: 300; line-height: 1; text-decoration: none;">&times;</a>
            </div>
            
            <div style="color: white; font-size: 0.875rem; margin-bottom: 1.5rem; opacity: 0.95; font-weight: 400;">
                BERIMAN • BERKARAKTER • BERILMU
            </div>
            
            <div style="color: white; font-size: 1.75rem; font-weight: bold; margin-bottom: 0.5rem; letter-spacing: 0.5px;">
                Lupa Password?
            </div>
            
            <div style="color: white; font-size: 0.875rem; margin-bottom: 1.75rem; opacity: 0.95; font-weight: 300;">
                Masukkan email Anda untuk menerima link reset password
            </div>
            
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif
            
            @if ($errors->any())
                <div class="alert alert-error">
                    <ul style="margin: 0; padding-left: 1.25rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                
                <div style="margin-bottom: 1.25rem;">
                    <label style="color: white; font-size: 0.95rem; display: block; margin-bottom: 0.5rem; font-weight: 500;">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        class="input-field" 
                        placeholder="Masukkan email Anda"
                        required
                        autocomplete="email"
                        value="{{ old('email') }}"
                    >
                </div>
                
                <button type="submit" class="btn-submit">
                    Kirim Link Reset Password
                </button>
                
                <a href="{{ route('login') }}" class="btn-back">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="15 18 9 12 15 6"></polyline>
                    </svg>
                    Kembali ke Login
                </a>
            </form>
        </div>
    </div>
</body>
</html>

