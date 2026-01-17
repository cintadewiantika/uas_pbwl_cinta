<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Inventaris Desa Mangkai Baru ✨</title>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <style>

            body {
                margin: 0;
                padding: 0;
                background: #4169E1; 
                background: linear-gradient(135deg, #4169E1 0%, #a2b9ff 70%, #ffffff 100%);
                background-attachment: fixed;
                height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                overflow: hidden;
                font-family: 'figtree', sans-serif;
                position: relative;
            }

            body::before {
                content: "";
                position: absolute;
                top: 0; left: 0; width: 100%; height: 100%;
                background-image: radial-gradient(rgba(255, 255, 255, 0.2) 1px, transparent 1px);
                background-size: 30px 30px;
                z-index: 0;
            }

            .bg-glow {
                position: absolute;
                width: 500px;
                height: 500px;
                background: radial-gradient(circle, rgba(65, 105, 225, 0.2) 0%, transparent 70%);
                border-radius: 50%;
                z-index: 0;
                filter: blur(50px);
            }

            .item-particle {
                position: absolute;
                color: rgba(65, 105, 225, 0.15);
                z-index: 1;
                pointer-events: none;
                animation: floatUpDown 18s infinite ease-in-out;
            }

            @keyframes floatUpDown {
                0%, 100% { transform: translateY(0) rotate(0deg); }
                50% { transform: translateY(-100vh) rotate(360deg); }
            }

            .welcome-card {
                position: relative;
                z-index: 10;
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(15px);
                border: 1px solid rgba(255, 255, 255, 0.4);
                padding: 3.5rem 2.5rem;
                border-radius: 2.5rem;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
                max-width: 600px;
                width: 90%;
                text-align: center;
                transition: transform 0.3s ease;
            }

            .badge {
                display: inline-block;
                padding: 8px 18px;
                background: rgba(65, 105, 225, 0.1);
                color: #4169E1;
                border-radius: 100px;
                font-size: 0.85rem;
                font-weight: 700;
                margin-bottom: 1.5rem;
                border: 1px solid rgba(65, 105, 225, 0.2);
            }

            h1 {
                font-size: 2.6rem;
                color: #1e293b;
                line-height: 1.2;
                margin-bottom: 1.2rem;
                font-weight: 800;
            }

            p {
                color: #64748b;
                font-size: 1.15rem;
                line-height: 1.7;
                margin-bottom: 2.5rem;
            }

            /* 4. Action Buttons */
            .btn-group {
                display: flex;
                gap: 1rem;
                justify-content: center;
                flex-wrap: wrap;
            }

            .btn {
                padding: 1rem 2.2rem;
                border-radius: 1rem;
                font-weight: 700;
                transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 10px;
                font-size: 1.05rem;
            }

            .btn-primary {
                background: #4169E1;
                color: white;
                box-shadow: 0 10px 20px -5px rgba(65, 105, 225, 0.4);
            }

            .btn-primary:hover {
                background: #2b4eb8;
                transform: scale(1.05);
                box-shadow: 0 15px 25px -5px rgba(65, 105, 225, 0.5);
            }

            .btn-outline {
                background: white;
                color: #4169E1;
                border: 2px solid #4169E1;
            }

            .btn-outline:hover {
                background: #f1f5ff;
                transform: scale(1.05);
            }

            footer {
                position: absolute;
                bottom: 25px;
                color: rgba(65, 105, 225, 0.8);
                font-size: 0.9rem;
                font-weight: 500;
                z-index: 10;
            }
        </style>
    </head>
    <body>
        <div class="bg-glow" style="top: -10%; left: -10%;"></div>
        <div class="bg-glow" style="bottom: -10%; right: -10%;"></div>

        <div class="item-particle fas fa-box" style="left: 10%; bottom: -100px; font-size: 40px; animation-delay: 0s;"></div>
        <div class="item-particle fas fa-laptop" style="left: 25%; bottom: -150px; font-size: 50px; animation-delay: 5s;"></div>
        <div class="item-particle fas fa-file-invoice" style="left: 70%; bottom: -180px; font-size: 45px; animation-delay: 8s;"></div>
        <div class="item-particle fas fa-tools" style="left: 85%; bottom: -110px; font-size: 32px; animation-delay: 3s;"></div>

        <div class="welcome-card">
            <div class="badge">✨SIMBARA (Sistem Inventaris Desa Mangkai Baru)✨</div>
            
            <h1>Kelola Aset Desa <br> Jadi Lebih <span style="color: #4169E1;">Mudah! 🚀</span></h1>
            
            <p>Selamat datang di platform resmi pendataan aset <b>Desa Mangkai Baru</b> 🏡. Mari wujudkan pengelolaan barang yang lebih rapi, transparan, dan modern dalam satu genggaman! 📑✨</p>

            <div class="btn-group">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                            ⚡ Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            Masuk Sekarang 📲
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline">
                                Daftar Akun 🙌
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>

        <footer>
            &copy; {{ date('Y') }} Sistem Inventaris Desa Mangkai Baru. by Cinta.
        </footer>
    </body>
</html>