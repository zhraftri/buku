<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Peminjaman Buku</title>
    <!-- Fonts -->
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: var(--app-font-body, 'Inter', sans-serif); }
    </style>
</head>
<body class="antialiased bg-[var(--app-bg)] text-[var(--app-text)]">
    {{ $slot }}
</body>
</html>
