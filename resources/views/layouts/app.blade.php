<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SparkLab</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @stack('head')
</head>
<body class="min-h-screen bg-stone-100 text-stone-800">
    <header class="border-b-4 border-teal-800 bg-white">
        <div class="mx-auto flex max-w-4xl flex-wrap items-end justify-between gap-3 px-4 pt-5 pb-3">
            <div>
                <h1 class="text-2xl font-bold text-teal-900">SparkLab</h1>
                <p class="text-sm text-stone-500">فحص ملفات البيانات باستخدام Spark</p>
            </div>
            <nav class="flex gap-5 text-sm">
                <a href="{{ route('datasets.index') }}" class="{{ request()->routeIs('datasets.*') ? 'font-bold text-teal-800 underline underline-offset-8' : 'text-stone-600' }}">ملفاتي</a>
                <a href="{{ route('runs.index') }}" class="{{ request()->routeIs('runs.*') ? 'font-bold text-teal-800 underline underline-offset-8' : 'text-stone-600' }}">المهام السابقة</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-6">
        @if (session('success'))
            <p class="mb-4 border-r-4 border-teal-700 bg-white p-3">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <p class="mb-4 border-r-4 border-rose-700 bg-white p-3 text-rose-800">{{ $errors->first() }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>