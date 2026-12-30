<!DOCTYPE html>
<html lang="id" translate="no">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="google" content="notranslate">
    <title>ROBOLEARN | Login Sistem</title>
    @include('partials.head-icons')
    
    <!-- Tailwind CSS CDN & Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Membunuh background kuning otomatis dari browser saat autofill */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active{
            -webkit-box-shadow: 0 0 0 30px white inset !important;
            -webkit-text-fill-color: #1e293b !important;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/robolearn-app.css') }}?v={{ is_file(public_path('css/robolearn-app.css')) ? filemtime(public_path('css/robolearn-app.css')) : 0 }}">
</head>
<body class="antialiased bg-white text-slate-800">
    {{ $slot }}
</body>
</html>