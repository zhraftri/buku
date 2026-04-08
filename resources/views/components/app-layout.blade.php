<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ auth()->user()->role == 'admin' ? 'Admin Dashboard' : 'Siswa Dashboard' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
    <!-- Cropper.js -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="antialiased bg-[var(--app-bg)] text-[var(--app-text)] flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white border border-slate-200 shadow-sm text-slate-600 flex-shrink-0 flex-col hidden md:flex sticky top-4 h-[calc(100vh-2rem)] z-40 rounded-3xl m-4">
        <div class="p-6 border-b border-slate-50">
            <span class="font-extrabold text-2xl tracking-tight flex items-center gap-3 text-slate-800">
                <div class="bg-[var(--app-primary)] p-2 text-white rounded-xl shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                E-Pustaka
            </span>
        </div>
        
        <div class="flex-grow py-8 px-4 space-y-2 overflow-y-auto">
            <div class="px-4 text-xs font-bold text-slate-400 uppercase tracking-widest mb-3">Menu Utama</div>
            <a href="{{ route('student.home') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('student.home') ? 'bg-indigo-50 text-[var(--app-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-[var(--app-primary)]' }}">
                <svg class="w-5 h-5 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Home
            </a>
            <a href="{{ route('student.katalog') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('student.katalog') ? 'bg-indigo-50 text-[var(--app-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-[var(--app-primary)]' }}">
                <svg class="w-5 h-5 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                Katalog Buku
            </a>
            <a href="{{ route('student.loans') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('student.loans') ? 'bg-indigo-50 text-[var(--app-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-[var(--app-primary)]' }}">
                <svg class="w-5 h-5 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h10M7 12h10M7 17h6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"></path></svg>
                Peminjaman Saya
            </a>
            <a href="{{ route('student.profile') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('student.profile') ? 'bg-indigo-50 text-[var(--app-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-[var(--app-primary)]' }}">
                <svg class="w-5 h-5 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                Profil Saya
            </a>
            
            @if(auth()->check() && auth()->user()->role === 'admin')
            <div class="px-4 text-xs font-bold text-slate-400 uppercase tracking-widest mb-3 mt-8 pt-6 border-t border-slate-100">Menu Admin</div>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-[var(--app-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-[var(--app-primary)]' }}">
                <svg class="w-5 h-5 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dashboard Admin
            </a>
            <a href="{{ route('admin.books.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.books.*') ? 'bg-indigo-50 text-[var(--app-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-[var(--app-primary)]' }}">
                <svg class="w-5 h-5 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                Kelola Buku
            </a>
            <a href="{{ route('admin.students.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.students.*') ? 'bg-indigo-50 text-[var(--app-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-[var(--app-primary)]' }}">
                <svg class="w-5 h-5 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Kelola Siswa
            </a>
            <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-50 text-[var(--app-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-[var(--app-primary)]' }}">
                <svg class="w-5 h-5 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                Kelola Kategori
            </a>
            <a href="{{ route('admin.loans.pending') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.loans.*') ? 'bg-indigo-50 text-[var(--app-primary)]' : 'text-slate-500 hover:bg-slate-50 hover:text-[var(--app-primary)]' }}">
                <svg class="w-5 h-5 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                Kelola Peminjaman
            </a>
            @endif
        </div>
        
        <div class="p-5 border-t border-slate-100 bg-slate-50/50">
            <a href="{{ route('student.profile') }}" class="flex items-center gap-3 mb-4 group block active:scale-95 transition-transform">
                @if(auth()->user()->avatar)
                    <img src="{{ auth()->user()->avatar }}" class="w-12 h-12 rounded-2xl object-cover shadow-sm border-2 border-white group-hover:border-indigo-100 transition-colors">
                @else
                    <div class="w-12 h-12 rounded-2xl bg-[var(--app-primary)] text-white flex items-center justify-center font-bold text-xl shadow-sm group-hover:bg-indigo-700 transition-colors">
                        {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
                    </div>
                @endif
                <div class="overflow-hidden flex-1">
                    <div class="font-bold text-sm truncate text-slate-800 group-hover:text-indigo-600 transition-colors">{{ auth()->user()->name ?? 'User' }}</div>
                    <div class="text-xs text-slate-500 capitalize font-medium">{{ auth()->user()->role ?? '' }}</div>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full bg-white hover:bg-rose-50 hover:text-rose-600 px-4 py-2.5 rounded-xl text-sm font-bold transition-all border border-slate-200 hover:border-rose-200 text-slate-600">Keluar</button>
            </form>
        </div>
    </aside>
    
    <!-- Mobile header -->
    <div class="md:hidden bg-white border-b border-slate-100 text-slate-800 p-4 flex justify-between items-center fixed w-full z-50 shadow-sm">
        <span class="font-bold text-lg tracking-tight flex items-center gap-2">
            <div class="bg-[var(--app-primary)] p-1.5 text-white rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
            </div>
            E-Pustaka
        </span>
        <button class="text-slate-500 hover:bg-slate-50 p-2 rounded-lg transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>
    </div>
    
    <!-- Main content area -->
    <div class="flex-grow w-full flex flex-col md:pt-0 pt-16 h-screen overflow-y-auto bg-[var(--app-bg)] relative">
        <main class="flex-grow w-full">
            {{ $slot }}
        </main>
        
        <footer class="bg-white border-t border-gray-200 py-8">
            <div class="max-w-7xl mx-auto px-4 text-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} E-Pustaka by Reyno. All rights reserved.
            </div>
        </footer>
    </div>
</body>
</html>
