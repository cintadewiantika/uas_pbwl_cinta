<x-guest-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            margin: 0; padding: 0;
            background: #4169E1; 
            background: linear-gradient(135deg, #4169E1 0%, #a2b9ff 70%, #ffffff 100%);
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden; 
            font-family: 'figtree', sans-serif;
            position: relative;
        }

        body::before {
            content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background-image: radial-gradient(rgba(255, 255, 255, 0.2) 1px, transparent 1px);
            background-size: 30px 30px; z-index: 0;
        }

        .item-particle {
            position: absolute;
            color: rgba(255, 255, 255, 0.2);
            z-index: 1;
            pointer-events: none;
            animation: floatUpDown 15s infinite ease-in-out;
        }

        @keyframes floatUpDown {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-100vh) rotate(360deg); }
        }

        .main-container {
            position: relative; z-index: 10; width: 100%;
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            height: 100%; 
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            border: 1px solid rgba(65, 105, 225, 0.3);
            border-radius: 2rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            padding: 1.5rem 2.2rem; 
            width: 100%;
            max-width: 380px; 
            text-align: center;
            backdrop-filter: blur(10px);
            margin-bottom: 10px; 
        }

        .input-group { position: relative; text-align: left; margin-top: 0.5rem; }
        
        .custom-input {
            width: 100%; 
            padding: 0.55rem 0.9rem; 
            border-radius: 0.75rem;
            border: 1px solid #cbd5e1; 
            background: #fff; 
            font-size: 0.85rem;
            transition: all 0.3s;
        }

        .btn-register {
            width: 100%; background: #4169E1; color: white; font-weight: bold;
            padding: 0.65rem; border-radius: 0.75rem; margin-top: 1rem;
            transition: 0.3s; display: flex; justify-content: center; align-items: center; border: none; cursor: pointer;
        }

        .footer {
            position: relative;
            z-index: 10;
            text-align: center;
            color: rgba(65, 105, 225, 0.7);
            font-size: 0.75rem;
            padding-bottom: 15px; 
        }

        .min-h-screen { background: none !important; min-height: unset !important; height: auto !important; }
        .min-h-screen > div:first-child { display: none !important; }
    </style>

    <div class="item-particle fas fa-user-plus" style="left: 10%; bottom: -100px; font-size: 40px; animation-delay: 0s;"></div>
    <div class="item-particle fas fa-file-signature" style="left: 25%; bottom: -150px; font-size: 50px; animation-delay: 5s;"></div>
    <div class="item-particle fas fa-id-card" style="left: 75%; bottom: -120px; font-size: 35px; animation-delay: 2s;"></div>
    <div class="item-particle fas fa-clipboard-list" style="left: 85%; bottom: -180px; font-size: 45px; animation-delay: 8s;"></div>
    <div class="main-container">
        <div class="glass-card">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Akun</h2>
            <p class="text-gray-400 text-xs mt-1">Sistem Inventaris Desa Mangkai Baru</p>
            <div class="mt-2 h-1 w-12 mx-auto rounded-full" style="background: #4169E1;"></div>

            <form method="POST" action="{{ route('register') }}" class="mt-3">
                @csrf

                <div class="input-group">
                    <label class="block text-xs font-semibold text-gray-600 mb-1 ml-1">NAMA LENGKAP</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="custom-input">
                    <x-input-error :messages="$errors->get('name')" class="mt-1" style="font-size: 10px;" />
                </div>

                <div class="input-group">
                    <label class="block text-xs font-semibold text-gray-600 mb-1 ml-1">EMAIL</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="custom-input">
                    <x-input-error :messages="$errors->get('email')" class="mt-1" style="font-size: 10px;" />
                </div>

                <div class="input-group">
                    <label class="block text-xs font-semibold text-gray-600 mb-1 ml-1">KATA SANDI</label>
                    <input id="password" type="password" name="password" required class="custom-input">
                    <x-input-error :messages="$errors->get('password')" class="mt-1" style="font-size: 10px;" />
                </div>

                <div class="input-group">
                    <label class="block text-xs font-semibold text-gray-600 mb-1 ml-1">KONFIRMASI SANDI</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="custom-input">
                </div>

                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus mr-2"></i> DAFTAR SEKARANG
                </button>

                <div class="mt-3 text-xs text-gray-400">
                    Sudah memiliki akun? 
                    <a href="{{ route('login') }}" class="font-bold hover:underline" style="color: #4169E1;">Masuk</a>
                </div>
            </form>
        </div>

        <footer class="footer">
            <p>&copy; {{ date('Y') }} Sistem Inventaris Desa Mangkai Baru. By Cinta.</p>
        </footer>
    </div>
</x-guest-layout>