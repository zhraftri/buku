<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900">Pinjam Buku</h1>
                <p class="text-slate-500">Pilih buku dan tentukan tanggal peminjaman. Durasi pinjam 10 hari.</p>
            </div>
            <a href="{{ route('student.loans') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-2xl border border-slate-200 text-slate-600 text-sm font-bold hover:border-indigo-200 hover:text-[var(--app-primary)] transition">
                Lihat Peminjaman Saya
            </a>
        </div>

        @if(session('success'))
            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 font-semibold">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="rounded-2xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-700 font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <form method="GET" action="{{ route('student.borrow') }}" class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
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
                    <option value="available" {{ ($sort ?? 'available') === 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="latest" {{ ($sort ?? '') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="az" {{ ($sort ?? '') === 'az' ? 'selected' : '' }}>A - Z</option>
                </select>
                @if(($categorySlug ?? '') || ($search ?? '') || (($sort ?? 'available') !== 'available'))
                    <a href="{{ route('student.borrow') }}" class="inline-flex justify-center items-center px-4 py-3 text-sm font-semibold rounded-2xl border border-slate-200 text-slate-600 bg-white hover:border-indigo-200 hover:text-[var(--app-primary)] transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        @if($books->isEmpty())
            <div class="bg-white rounded-3xl p-16 text-center border-2 border-dashed border-slate-200">
                <h3 class="text-xl font-bold text-slate-900 mb-1">Belum Ada Buku</h3>
                <p class="text-md text-slate-500 max-w-sm mx-auto">Tidak ada buku untuk dipinjam. Coba ubah filter atau cari judul lain.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-7">
                @foreach($books as $book)
                    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm flex flex-col">
                        <div class="mx-auto w-[110px] h-[160px] rounded-2xl bg-slate-100 overflow-hidden">
                            @if($book->cover)
                                <img src="{{ $book->cover }}" alt="{{ $book->title }}" class="w-full h-full object-cover" />
                            @else
                                <div class="w-full h-full flex items-center justify-center text-xs font-bold text-slate-400">Buku</div>
                            @endif
                        </div>
                        <div class="mt-4 flex-1">
                            <div class="text-xs font-semibold text-[var(--app-primary)] bg-[var(--app-primary-50)] inline-flex px-2 py-1 rounded-full">
                                {{ $book->category?->name ?? 'Umum' }}
                            </div>
                            <h3 class="mt-2 text-sm font-bold text-slate-900 line-clamp-2">{{ $book->title }}</h3>
                            <p class="text-xs text-slate-500 truncate">{{ $book->author }}</p>
                            <p class="mt-2 text-xs font-semibold {{ $book->stock > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $book->stock > 0 ? 'Stok tersedia: ' . $book->stock : 'Stok habis' }}
                            </p>
                        </div>

                        <form method="POST" action="{{ route('student.loans.store', $book) }}" class="mt-4 space-y-3">
                            @csrf
                            <input type="date" name="borrow_date" value="{{ old('borrow_date', now()->toDateString()) }}" min="{{ now()->toDateString() }}" class="w-full rounded-2xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 focus:ring-2 focus:ring-[var(--app-primary)] focus:border-transparent" required />
                            <button type="submit" class="w-full bg-[var(--app-primary)] hover:bg-indigo-700 text-white py-2.5 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all shadow-lg shadow-indigo-100 disabled:opacity-60 disabled:cursor-not-allowed" {{ $book->stock > 0 ? '' : 'disabled' }}>
                                {{ $book->stock > 0 ? 'Pinjam Buku' : 'Stok Habis' }}
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
