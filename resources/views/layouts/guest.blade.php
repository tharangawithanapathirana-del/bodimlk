<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'BodimLK') }}</title>

    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif !important;
            background: linear-gradient(135deg, #FFF4E8 0%, #FFFFFF 60%) !important;
            color: #1F2937;
        }
        h1, h2 { font-family: 'Poppins', sans-serif; }
        .bg-white { border-radius: 18px !important; box-shadow: 0 12px 32px rgba(255,106,0,0.10) !important; border: 1px solid rgba(255,106,0,0.12) !important; }
        .bg-gray-800 { background-color: #FF6A00 !important; }
        .bg-gray-800:hover { background-color: #E65C00 !important; }
        .text-indigo-600 { color: #FF6A00 !important; }
        .border-indigo-500 { border-color: #FF6A00 !important; }
        .focus\:border-indigo-500:focus { border-color: #FF6A00 !important; box-shadow: 0 0 0 0.2rem rgba(255,106,0,0.18) !important; }
        input[type="text"], input[type="email"], input[type="password"] {
            border-radius: 10px !important;
        }

        /* Show / Hide password button */
        .password-wrapper {
            position: relative;
            width: 100%;
        }
        .password-input {
            padding-right: 64px !important;
        }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #FF6A00;
            font-weight: 600;
            font-size: 0.82rem;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 6px;
            z-index: 10;
        }
        .password-toggle:hover {
            background: #FFF4E8;
        }
    </style>
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
        <div>
            <a href="/" class="d-flex flex-column align-items-center text-decoration-none">
                <img src="{{ asset('images/logo.jpg') }}" alt="BodimLK Logo"
                     style="width:84px;height:84px;object-fit:contain;border-radius:18px;box-shadow:0 8px 20px rgba(255,106,0,0.18);background:#fff;">
                <span class="mt-2" style="font-family:'Poppins';font-weight:800;font-size:1.4rem;color:#FF6A00;">
                    Bodim<span style="color:#FFC107;">LK</span>
                </span>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white shadow-md overflow-hidden sm:rounded-lg">
            {{ $slot }}
        </div>
    </div>
    <script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;

        if (input.type === 'password') {
            input.type = 'text';
            btn.textContent = 'Hide';
        } else {
            input.type = 'password';
            btn.textContent = 'Show';
        }
    }
</script>
</body>
</html>