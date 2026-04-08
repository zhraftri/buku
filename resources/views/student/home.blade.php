<x-app-layout>
    <!-- Short Header -->
    <div class="bg-indigo-50 border-b border-indigo-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Halo, {{ auth()->user()->name ?? 'Siswa' }}</h1>
                    <p class="text-sm text-gray-600 mt-1">
                        <span class="font-medium text-[var(--app-primary)]">NISN:</span> {{ auth()->user()->nisn ?? '-' }} &bull;
                        <span class="font-medium text-[var(--app-primary)]">Kelas:</span> {{ auth()->user()->kelas ?? '-' }} &bull;
                        <span class="font-medium text-[var(--app-primary)]">Jurusan:</span> {{ auth()->user()->jurusan ?? '-' }}
                    </p>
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
