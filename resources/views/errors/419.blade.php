<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>419 — Session Expired</title>
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen flex items-center justify-center">
        <div class="text-center">
            <h1 class="text-6xl font-bold text-gray-300">419</h1>
            <p class="mt-4 text-lg text-gray-600">Sesi telah berakhir. Silakan muat ulang halaman.</p>
            <a href="{{ url()->current() }}" class="mt-6 inline-block text-sm text-indigo-600 hover:text-indigo-500">
                ← Muat ulang
            </a>
        </div>
    </div>
</body>
</html>
