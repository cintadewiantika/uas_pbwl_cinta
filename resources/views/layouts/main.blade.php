<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Inventaris</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #87CEFA !important;
            background: linear-gradient(135deg, #87CEFA 0%, #b0e2ff 100%) !important;
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden; 
        }

        .floating-icon {
            position: fixed;
            color: rgba(255, 255, 255, 0.2);
            z-index: -1;
            pointer-events: none;
            animation: floatAnim 20s infinite ease-in-out;
        }

        @keyframes floatAnim {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-100vh) rotate(360deg); }
        }

        .main-content {
            position: relative;
            z-index: 1;
            padding-top: 25px;
        }
    </style>
</head>
<body>
    @include('layouts.navigation')

    <i class="floating-icon fas fa-box" style="left: 10%; bottom: -100px; font-size: 40px; animation-delay: 0s;"></i>
    <i class="floating-icon fas fa-laptop" style="left: 30%; bottom: -150px; font-size: 50px; animation-delay: 4s;"></i>
    <i class="floating-icon fas fa-tools" style="left: 55%; bottom: -120px; font-size: 35px; animation-delay: 2s;"></i>
    <i class="floating-icon fas fa-archive" style="left: 85%; bottom: -180px; font-size: 45px; animation-delay: 7s;"></i>

    <div class="main-content">
        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
           
            window.setTimeout(function() {
                $(".alert").fadeTo(500, 0).slideUp(500, function(){
                    $(this).remove(); 
                });
            }, 3000);
        });
    </script>
</body>
</html>