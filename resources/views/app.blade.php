<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title inertia>PENJAGA • Penjadwalan &amp; Rekap Jaga Ujian | Politeknik Krakatau</title>

    @php
        $faviconUrl = null;
        try {
            $faviconUrl = \App\Models\AppSetting::current()?->logo_url;
        } catch (\Throwable $e) {
            $faviconUrl = null;
        }
        $defaultSvgFavicon = "data:image/svg+xml," . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="48" fill="#facc15" stroke="#ca8a04" stroke-width="2"/><circle cx="50" cy="50" r="41" fill="#1e3a8a" stroke="#ca8a04" stroke-width="1.5"/><circle cx="50" cy="50" r="29" fill="#ffffff"/><polygon points="50,28 67,52 33,52" fill="#1e40af"/><polygon points="50,28 59,52 41,52" fill="#3b82f6"/><circle cx="50" cy="36" r="4" fill="#f59e0b"/><path d="M30 52 Q40 48 50 52 Q60 56 70 52 L70 65 Q60 61 50 65 Q40 69 30 65 Z" fill="#0284c7"/><path d="M30 58 Q40 54 50 58 Q60 62 70 58 L70 68 Q60 64 50 68 Q40 72 30 68 Z" fill="#0369a1"/></svg>');
    @endphp
    <link rel="icon" href="{{ $faviconUrl ?: $defaultSvgFavicon }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl ?: $defaultSvgFavicon }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <script>
        (function () {
            try {
                const theme = localStorage.getItem('theme');
                if (theme === 'dark' || (!theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    @routes
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased selection:bg-blue-600 selection:text-white min-h-screen">
    @inertia
</body>
</html>
