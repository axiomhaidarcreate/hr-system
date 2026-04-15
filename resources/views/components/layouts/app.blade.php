<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'نظام إدارة الموارد' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- 
    Layout strategy:
    - Sidebar: fixed, right:0, top:0, height:100vh → always visible, never scrolls
    - Body: has padding-right:16rem so content is never hidden behind sidebar
    - Header: sticky top:0 → stays at top when page scrolls
    - Body itself scrolls → simplest possible, works everywhere
--}}
<body class="bg-bg-light text-text-main font-sans antialiased" style="padding-right: 16rem;">

    {{-- Fixed Sidebar --}}
    <x-sidebar />

    {{-- Sticky Header --}}
    <x-header />

    {{-- Page content — scrolls with the body naturally --}}
    <main class="p-6 lg:p-8">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="px-8 py-5 border-t border-slate-200 bg-white">
        <div class="flex justify-between items-center">
            <p class="text-xs text-slate-400">&copy; 2024 المكتب التنفيذي. جميع الحقوق محفوظة</p>
            <div class="flex gap-4 text-xs text-slate-400">
                <a href="#" class="hover:text-primary transition">الدعم الفني</a>
                <a href="#" class="hover:text-primary transition">سياسة الخصوصية</a>
            </div>
        </div>
    </footer>

</body>
</html>
