<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TMS NURANI - MTs Nurul Aiman</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        .header {
            background: #2E7D32;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .logo-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .logo-icon {
            width: 50px;
            height: 50px;
            background: #7dd3fc;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.25rem;
        }
        
        .logo-text h1 {
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0;
        }
        
        .logo-text p {
            color: white;
            font-size: 0.9rem;
            margin: 0;
        }
        
        .nav-menu {
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        
        .nav-link {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s;
        }
        
        .nav-link:hover {
            opacity: 0.8;
        }
        
        .login-btn {
            background: transparent;
            border: 2px solid white;
            color: white !important;
            padding: 0.5rem 1.5rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none !important;
            transition: background 0.3s;
            pointer-events: auto;
            position: relative;
            z-index: 10;
        }
        
        .login-btn:hover {
            background: rgba(255,255,255,0.1);
            color: white !important;
            text-decoration: none !important;
        }
        
        .login-btn:visited,
        .login-btn:active,
        .login-btn:focus {
            color: white !important;
            text-decoration: none !important;
        }
        
        .hero-section {
            position: relative;
            width: 100%;
            height: 90vh;
            overflow: hidden;
        }
        
        .hero-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.3);
        }
        
        .hero-content {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 2rem;
            z-index: 2;
        }
        
        .hero-text-1 {
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .hero-text-2 {
            color: white;
            font-size: 4rem;
            font-weight: 900;
            margin-bottom: 1rem;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.7);
            letter-spacing: 2px;
        }
        
        .hero-text-3 {
            background: #fbbf24;
            color: #1f2937;
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1rem;
            display: inline-block;
        }
        
        .hero-text-4 {
            color: white;
            font-size: 1.25rem;
            margin-top: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        
        .hero-buttons {
            position: absolute;
            bottom: 3rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 1.5rem;
            z-index: 3;
        }
        
        .hero-button {
            background: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .hero-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        
        .hero-button-icon {
            width: 30px;
            height: 30px;
            color: #4CAF50;
        }
        
        .hero-button-text {
            font-weight: 600;
            color: #1f2937;
            font-size: 1rem;
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }
            
            .nav-menu {
                flex-direction: column;
                gap: 1rem;
                width: 100%;
            }
            
            .hero-text-2 {
                font-size: 2.5rem;
            }
            
            .hero-buttons {
                flex-direction: column;
                width: 90%;
            }
            
            .hero-button {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="logo-section">
            <div class="logo-icon">im</div>
            <div class="logo-text">
                <h1>TMS NURANI</h1>
                <p>MTs Nurul Aiman</p>
            </div>
        </div>
        
        <nav class="nav-menu">
            <a href="/" class="nav-link">BERANDA</a>
            <a href="#" class="nav-link">TENTANG</a>
            <a href="{{ route('login') }}" class="login-btn">
                LOGIN
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </a>
        </nav>
    </header>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-image" style="background-image: url('{{ asset('image/foto_MTS/20251002_111603-fotor-20251022164553.png') }}'); background-size: cover; background-position: center;"></div>
        <div class="hero-overlay"></div>
        
        <div class="hero-content">
            <div class="hero-text-1">Madrasah Tsanawiyah Unggulan</div>
            <div class="hero-text-2">MENCIPTAKAN MASA DEPAN</div>
            <div class="hero-text-3">BERKONTRIBUSI UNTUK DUNIA</div>
            <div class="hero-text-4">Membangun Generasi Berkarakter dan Berprestasi</div>
        </div>
        
        <div class="hero-buttons">
            <button class="hero-button">
                <svg class="hero-button-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 14l9-5-9-5-9 5 9 5z"></path>
                    <path d="M12 14l6.16-3.422a12.083 12.083 0 0 1 .665 6.479A11.952 11.952 0 0 0 12 20.055a11.952 11.952 0 0 0-6.824-2.998 12.078 12.078 0 0 1 .665-6.479L12 14z"></path>
                    <path d="M12 14v7"></path>
                    <path d="M12 21.195V14"></path>
                </svg>
                <span class="hero-button-text">MTs Nurul Aiman</span>
            </button>
            
            <button class="hero-button">
                <svg class="hero-button-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                <span class="hero-button-text">PENDIDIKAN BERKUALITAS</span>
            </button>
            
            <button class="hero-button">
                <svg class="hero-button-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                    <path d="M2 17l10 5 10-5"></path>
                    <path d="M2 12l10 5 10-5"></path>
                </svg>
                <span class="hero-button-text">UNGGUL</span>
            </button>
        </div>
    </section>
</body>
</html>
