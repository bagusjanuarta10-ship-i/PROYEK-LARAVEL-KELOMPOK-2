<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'BAGUS JANUARTA // ISSUE 02')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Space+Mono:ital,wght@0,400;0,700;1,400&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --accent: #FF5C1B;
            --accent-soft: rgba(255, 92, 27, 0.14);
            --bg-main: #0E0E0D;
            --card-bg: #171715;
            --ink: #F3EFE6;
            --muted: #9E9A90;
            --line: #2C2B28;
        }
        body {
            font-family: 'Space Grotesk', sans-serif;
            background-color: var(--bg-main);
            color: var(--ink);
            background-image: radial-gradient(rgba(243, 239, 230, 0.08) 1px, transparent 1px);
            background-size: 24px 24px;
        }
        .font-display { font-family: 'Syne', sans-serif; }
        .font-mono-alt { font-family: 'Space Mono', monospace; }
        .zine-card {
            background-color: var(--card-bg);
            border: 1px solid var(--line);
            transition: border-color 0.25s ease;
        }
        .zine-card:hover { border-color: var(--accent); }
        .accent-text { color: var(--accent); }
        .accent-bg { background-color: var(--accent); color: #0E0E0D; }
        .accent-pill {
            background-color: var(--accent-soft);
            color: var(--accent);
            border: 1px solid var(--accent);
        }
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 22s linear infinite;
        }
        @keyframes spinVinyl {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .vinyl-spin { animation: spinVinyl 6s linear infinite; }
        .vinyl-paused { animation-play-state: paused; }
    </style>
</head>
<body class="min-h-screen overflow-x-hidden selection:bg-[#FF5C1B] selection:text-black">
    <!-- Top Editorial Bar -->
    <header class="sticky top-0 z-40 border-b border-[#2C2B28] bg-[#0E0E0D]/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-3.5 text-xs font-mono-alt uppercase tracking-wider">
            <div class="flex items-center gap-3">
                <span class="inline-block h-2.5 w-2.5 rounded-full accent-bg animate-pulse"></span>
                <span>DENPASAR // <span id="liveClock">--:--:--</span> WITA</span>
            </div>
            <div class="hidden text-[#9E9A90] sm:block">KELOMPOK 02 — LARAVEL CRUD ARCHIVE</div>
            <a href="/" class="rounded-full border border-[#2C2B28] px-3.5 py-1.5 transition hover:border-[var(--accent)] hover:text-[var(--accent)]">
                ← BERANDA
            </a>
        </div>
    </header>

    <!-- Slot Konten Halaman Anak -->
    @yield('content')

    <!-- Footer -->
    <footer class="mx-auto mt-10 max-w-6xl px-5 pb-10">
        <div class="flex flex-col items-center justify-between gap-2 border-t border-[#2C2B28] pt-6 font-mono-alt text-xs text-[#9E9A90] sm:flex-row">
            <span>© 2026 BAGUS JANUARTA — PROYEK LARAVEL KELOMPOK 2</span>
            <span>MVC + BLADE TEMPLATING + MYSQL CRUD</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>