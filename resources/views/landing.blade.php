<x-guest-layout>
    <div class="min-h-screen bg-gray-50 flex flex-col justify-center relative overflow-hidden">
        <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-[30%] -right-[10%] w-[70%] h-[70%] rounded-full bg-[#4f46e5]/10 blur-3xl"></div>
            <div class="absolute top-[60%] -left-[10%] w-[50%] h-[50%] rounded-full bg-blue-100/50 blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            <div class="text-center max-w-3xl mx-auto">
                <div class="inline-flex items-center justify-center p-3 bg-indigo-100 rounded-2xl mb-8 shadow-sm">
                    <svg class="w-10 h-10 text-[#4f46e5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 tracking-tight mb-6 leading-tight">
                    Masa Depan <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#4f46e5] to-blue-500">Perpustakaan</span> Sekolah Anda
                </h1>
                <p class="text-xl text-gray-600 mb-10 leading-relaxed font-light">
                    Akses ribuan koleksi buku unggulan, pinjam dengan mudah, dan tingkatkan wawasan Anda secara digital melalui E-Pustaka.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <button onclick="openLoginModal()" class="inline-flex justify-center items-center px-8 py-4 text-lg font-bold rounded-xl text-white bg-[#4f46e5] hover:bg-indigo-700 shadow-xl shadow-indigo-200 transition-all transform hover:-translate-y-1">
                        Mulai Membaca Sekarang
                    </button>
                    <a href="{{ route('register') }}" class="inline-flex justify-center items-center px-8 py-4 text-lg font-bold rounded-xl text-[#4f46e5] bg-white border border-gray-200 hover:border-indigo-200 hover:bg-indigo-50 hover:shadow-lg transition-all transform hover:-translate-y-1">
                        Daftar Akun Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    @include('partials.login-modal')
</x-guest-layout>
