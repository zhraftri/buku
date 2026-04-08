<x-app-layout>
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <form method="GET" action="{{ route('student.katalog') }}" class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="relative w-full lg:max-w-md">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" /></svg>
                </div>
                <input type="text" name="q" value="{{ $search ?? '' }}" class="block w-full pl-12 pr-4 py-3 border border-slate-200 rounded-2xl bg-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[var(--app-primary)] focus:border-transparent sm:text-sm transition shadow-sm" placeholder="Cari judul buku, penulis...">
            </div>

            <div class="flex flex-col sm:flex-row gap-3 w-full lg:w-auto">
                <select name="category" class="w-full sm:w-56 border-slate-200 text-sm font-semibold rounded-2xl text-slate-700 outline-none focus:ring-[var(--app-primary)] focus:border-[var(--app-primary)] py-3 px-4 bg-white" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" {{ $categorySlug === $category->slug ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <select name="sort" class="w-full sm:w-48 border-slate-200 text-sm font-semibold rounded-2xl text-slate-700 outline-none focus:ring-[var(--app-primary)] focus:border-[var(--app-primary)] py-3 px-4 bg-white" onchange="this.form.submit()">
                    <option value="latest" {{ ($sort ?? 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="popular" {{ ($sort ?? '') === 'popular' ? 'selected' : '' }}>Terpopuler</option>
                    <option value="az" {{ ($sort ?? '') === 'az' ? 'selected' : '' }}>A - Z</option>
                </select>
                @if(($categorySlug ?? '') || ($search ?? '') || (($sort ?? 'latest') !== 'latest'))
                    <a href="{{ route('student.katalog') }}" class="inline-flex justify-center items-center px-4 py-3 text-sm font-semibold rounded-2xl border border-slate-200 text-slate-600 bg-white hover:border-indigo-200 hover:text-[var(--app-primary)] transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        @if($books->isEmpty())
            <div class="bg-white rounded-3xl p-16 text-center border-2 border-dashed border-slate-200">
                <div class="inline-flex justify-center items-center w-20 h-20 rounded-full bg-[var(--app-primary-50)] text-[var(--app-primary)] mb-4">
                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-1">Belum Ada Buku</h3>
                <p class="text-md text-slate-500 max-w-sm mx-auto">Kami sedang menambahkan koleksi baru. Coba pilih kategori lain atau kembali lagi nanti.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-7">
                @foreach($books as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>
        @endif
    </section>
</x-app-layout>
