<x-guest-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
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

        .main-container {
            position: relative;
            z-index: 10;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            border: 1px solid rgba(65, 105, 225, 0.3);
            border-radius: 2rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            padding: 2.5rem;
            width: 100%;
            max-width: 400px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .input-group { position: relative; text-align: left; margin-top: 1.25rem; }
        
        .custom-input {
            width: 100%; padding: 0.75rem 1rem; border-radius: 0.75rem;
            border: 1px solid #cbd5e1; background: #fff; transition: all 0.3s;
        }
        
        .custom-input:focus {
            border-color: #4169E1; box-shadow: 0 0 0 3px rgba(65, 105, 225, 0.2); outline: none;
        }

        /* PERBAIKAN POSISI ICON MATA */
        #toggleBtn { 
            position: absolute; 
            right: 15px; 
            top: 40px; /* Menyesuaikan jarak dari atas label */
            transform: translateY(15%); /* Geser sedikit agar benar-benar center */
            color: #94a3b8; 
            cursor: pointer; 
            border: none; 
            background: none; 
            padding: 0;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-login {
            width: 100%; background: #4169E1; color: white; font-weight: bold;
            padding: 0.75rem; border-radius: 0.75rem; margin-top: 2rem;
            transition: 0.3s; display: flex; justify-content: center; align-items: center; border: none; cursor: pointer;
        }
        
        .btn-login:hover { background: #2b4eb8; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(65, 105, 225, 0.4); }

        .footer {
            position: absolute; 
            bottom: 20px;
            left: 0;
            right: 0;
            z-index: 10;
            text-align: center;
            color: rgba(65, 105, 225, 0.7);
            font-size: 0.8rem;
        }

        .min-h-screen { background: none !important; min-height: unset !important; height: auto !important; }
        .min-h-screen > div:first-child { display: none !important; }
    </style>

    <div class="bg-glow" style="top: -10%; left: -10%;"></div>
    <div class="bg-glow" style="bottom: -10%; right: -10%;"></div>

    <div class="item-particle fas fa-box" style="left: 5%; bottom: -100px; font-size: 40px; animation-delay: 0s;"></div>
    <div class="item-particle fas fa-laptop" style="left: 20%; bottom: -150px; font-size: 50px; animation-delay: 5s;"></div>
    <div class="item-particle fas fa-tools" style="left: 40%; bottom: -120px; font-size: 30px; animation-delay: 2s;"></div>
    <div class="item-particle fas fa-archive" style="left: 60%; bottom: -180px; font-size: 45px; animation-delay: 8s;"></div>
    <div class="item-particle fas fa-print" style="left: 80%; bottom: -130px; font-size: 35px; animation-delay: 4s;"></div>
    <div class="item-particle fas fa-mouse" style="left: 15%; bottom: -200px; font-size: 25px; animation-delay: 7s;"></div>
    <div class="item-particle fas fa-keyboard" style="left: 75%; bottom: -160px; font-size: 38px; animation-delay: 10s;"></div>

    <div class="main-container">
        <div class="glass-card">
            <h2 class="text-3xl font-bold text-gray-800">Selamat Datang di</h2>
            <p class="text-gray-400 text-sm mt-1">Sistem Inventaris Desa Mangkai Baru</p>
            <div class="mt-3 h-1 w-12 mx-auto rounded-full" style="background: #4169E1;"></div>

            <x-auth-session-status class="mb-4 mt-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="input-group">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="custom-input">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="input-group">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required class="custom-input">
                    <button type="button" id="toggleBtn" onclick="togglePassword()">
                        <i id="eyeIcon" class="fas fa-eye"></i>
                    </button>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="flex items-center justify-between mt-4 text-xs">
                    <label class="inline-flex items-center text-gray-500">
                        <input type="checkbox" name="remember" class="rounded border-gray-300" style="color: #4169E1;">
                        <span class="ml-2">Ingat saya</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="hover:underline" style="color: #4169E1;">Lupa sandi?</a>
                    @endif
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt mr-2"></i> MASUK KE SISTEM
                </button>

                <div class="mt-6 text-xs text-gray-400">
                    Belum memiliki akun? 
                    <a href="{{ route('register') }}" class="font-bold hover:underline" style="color: #4169E1;">Daftar Sekarang</a>
                </div>
            </form>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; {{ date('Y') }} Sistem Inventaris Desa Mangkai Baru. By Cinta.</p>
    </footer>

    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('eyeIcon');
            
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</x-guest-layout>