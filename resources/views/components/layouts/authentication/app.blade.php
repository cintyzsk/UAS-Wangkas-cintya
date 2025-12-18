<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - {{ config('app.name') }}</title>
    
    <link rel="shortcut icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 33 34'%3E%3Cpath d='M3 27.472c0 4.409 6.18 5.552 13.5 5.552 7.281 0 13.5-1.103 13.5-5.513s-6.179-5.552-13.5-5.552c-7.281 0-13.5 1.103-13.5 5.513z' fill='%23a55eea'/%3E%3Ccircle cx='16.5' cy='8.8' r='8.8' fill='%23ff6b6b'/%3E%3C/svg%3E" type="image/x-icon">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" crossorigin href="{{ asset('compiled/css/app.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('compiled/css/app-dark.css') }}">
    <link rel="stylesheet" crossorigin href="{{ asset('compiled/css/auth.css') }}">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #ff6b6b 0%, #a55eea 100%);
            --soft-bg: #f8faff;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            background: var(--soft-bg);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        /* Background Animasi Modern untuk Halaman Login */
        #auth {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            z-index: 1;
        }

        #auth::before {
            content: "";
            position: absolute;
            top: -10%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: var(--primary-gradient);
            filter: blur(100px);
            opacity: 0.15;
            z-index: -1;
            border-radius: 50%;
        }

        #auth::after {
            content: "";
            position: absolute;
            bottom: -10%;
            left: -10%;
            width: 350px;
            height: 350px;
            background: var(--primary-gradient);
            filter: blur(100px);
            opacity: 0.15;
            z-index: -1;
            border-radius: 50%;
        }

        /* Reset Warna Biru Bawaan Mazer/Bootstrap */
        .btn-primary {
            background: var(--primary-gradient) !important;
            border: none !important;
            box-shadow: 0 8px 15px rgba(165, 94, 234, 0.2) !important;
            transition: all 0.3s ease !important;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px rgba(165, 94, 234, 0.3) !important;
            opacity: 0.9;
        }

        .text-primary {
            color: #a55eea !important;
        }

        .form-check-input:checked {
            background-color: #a55eea !important;
            border-color: #a55eea !important;
        }

        .form-control:focus {
            border-color: #a55eea !important;
            box-shadow: 0 0 0 0.25rem rgba(165, 94, 234, 0.1) !important;
        }

        /* Style khusus untuk link (Lupa Password, Daftar) */
        a {
            color: #a55eea;
            text-decoration: none;
            font-weight: 600;
        }
        
        a:hover {
            color: #ff6b6b;
        }
    </style>
</head>

<body>
    <script src="{{ asset('static/js/initTheme.js') }}"></script>
    
    <div id="auth">
        <div class="container">
            {{ $slot }}
        </div>
    </div>

    <script src="{{ asset('compiled/js/app.js') }}"></script>
</body>

</html>