<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Halaman Wisnu & Rachel')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background: radial-gradient(circle at top left, #ffe4f0 0%, #fff7fb 45%, #fce7f3 100%);
            color: #4a2c3a;
        }
        .font-cute { font-family: 'Fredoka', sans-serif; }
        .btn-pink {
            background: linear-gradient(135deg, #ff4d94 0%, #e11d74 100%);
            box-shadow: 0 8px 20px rgba(225, 29, 116, 0.28);
        }
        .btn-pink:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
        }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .float-icon { animation: floatSlow 4s ease-in-out infinite; }
    </style>
</head>
<body class="relative min-h-screen overflow-x-hidden py-10 px-4">
    <!-- Dekorasi Mengambang -->
    <div class="pointer-events-none fixed left-8 top-20 text-2xl opacity-75 float-icon">🎀</div>
    <div class="pointer-events-none fixed right-10 top-28 text-2xl opacity-75 float-icon" style="animation-delay: 1s;">🌸</div>
    <div class="pointer-events-none fixed left-10 bottom-24 text-2xl opacity-75 float-icon" style="animation-delay: 1.8s;">✨</div>
    <div class="pointer-events-none fixed right-12 bottom-20 text-2xl opacity-75 float-icon" style="animation-delay: 0.6s;">🌷</div>

    <!-- Konten Utama -->
    @yield('content')

    @stack('scripts')
</body>
</html>