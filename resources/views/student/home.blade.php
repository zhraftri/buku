<x-app-layout>
    <!-- Search Hero Section -->
    <div class="relative bg-white overflow-hidden border-b border-slate-100">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-50/50 via-white to-white pointer-events-none"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <div class="text-center space-y-8">
                <div class="space-y-4">
                    <h1 class="text-4xl sm:text-5xl font-black text-slate-900 tracking-tight">
                        Cari Buku <span class="text-[var(--app-primary)]">Favoritmu</span>
                    </h1>
                    <p class="text-slate-500 font-medium text-lg max-w-2xl mx-auto">
                        Akses ribuan koleksi buku perpustakaan secara digital dengan satu kali klik.
                    </p>
                </div>

                <div class="max-w-3xl mx-auto">
                    <form action="{{ route('student.katalog') }}" method="GET" class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-6 flex items-center pointer-events-none">
                            <svg class="h-6 w-6 text-slate-400 group-focus-within:text-[var(--app-primary)] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="q" 
                            class="block w-full pl-16 pr-32 py-5 sm:py-6 bg-white border-2 border-slate-100 rounded-[2rem] text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-[var(--app-primary)] transition-all shadow-xl shadow-indigo-100/50 text-lg sm:text-xl font-semibold"
                            placeholder="Cari judul buku, penulis, atau kategori...">
                        <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 bg-[var(--app-primary)] hover:bg-indigo-700 text-white px-6 sm:px-8 py-3 sm:py-4 rounded-[1.5rem] font-bold text-sm sm:text-base transition-all transform active:scale-95 shadow-lg shadow-indigo-200 hidden xs:block">
                            Cari Sekarang
                        </button>
                    </form>
                    
                    <div class="mt-6 flex flex-wrap justify-center gap-3">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest py-2 px-1">Populer:</span>
                        @foreach($categories->take(4) as $cat)
                            <a href="{{ route('student.katalog', ['category' => $cat->slug]) }}" class="px-4 py-2 bg-indigo-50 hover:bg-[var(--app-primary)] hover:text-white text-[var(--app-primary)] text-xs font-bold rounded-full transition-all border border-indigo-100">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
        <!-- Popular Books Section -->
        <section>
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2">
                    Buku Populer
                </h2>
                <a href="{{ route('student.katalog') }}" class="text-sm font-medium text-[var(--app-primary)] hover:text-indigo-700 transition-colors">Lihat Semua &rarr;</a>
            </div>
            
            @if($popularBooks->isEmpty())
                <div class="bg-white rounded-2xl p-8 text-center border border-gray-100 shadow-sm">
                    <p class="text-gray-500">Belum ada buku populer.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                    @foreach($popularBooks as $book)
                        <x-book-card :book="$book" />
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Collection Section -->
        <section>
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-2xl font-black text-slate-900 flex items-center gap-3">
                    <div class="bg-indigo-50 p-2 rounded-xl text-[var(--app-primary)]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    Koleksi Terbaru
                </h2>
                <a href="{{ route('student.katalog') }}" class="text-sm font-bold text-[var(--app-primary)] hover:underline underline-offset-4">Lihat Semua Katalog</a>
            </div>
            
            @if($collectionBooks->isEmpty())
                <div class="bg-white rounded-3xl p-12 text-center border border-slate-100 shadow-sm">
                    <p class="text-slate-400 font-medium">Koleksi buku masih kosong.</p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                    @foreach($collectionBooks as $book)
                        <x-book-card :book="$book" />
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
