<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-12 space-y-10">
        <a href="{{ route('student.home') }}" class="text-slate-400 hover:text-[var(--app-primary)] font-bold text-sm flex items-center gap-2 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Beranda
        </a>

        <div class="grid gap-10 lg:grid-cols-[0.9fr_1.1fr] items-start">
            <div class="space-y-6">
                <div class="rounded-[32px] border border-slate-200 bg-white/90 p-8 shadow-sm">
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-xs font-black uppercase tracking-widest text-[var(--app-primary)] bg-[var(--app-primary-50)] px-3 py-1 rounded-full border border-indigo-100">
                            {{ $book->category?->name ?? 'Umum' }}
                        </span>
                        <span class="text-xs font-bold {{ ($book->stock ?? 0) > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ ($book->stock ?? 0) > 0 ? 'Tersedia' : 'Stok Habis' }}
                        </span>
                    </div>

                    <div class="flex justify-center">
                        <div class="group">
                            <div class="book-wrapper mx-auto w-[220px] h-[320px] sm:w-[260px] sm:h-[380px] lg:w-[300px] lg:h-[430px]">
                                <div class="book-3d relative w-full h-full rounded-l-[4px] rounded-r-2xl shadow-2xl">
                                    <div class="book-back"></div>
                                    <div class="book-pages"></div>
                                    <div class="absolute inset-0 rounded-l-[4px] rounded-r-2xl overflow-hidden z-10 bg-slate-200">
                                        @if ($book->cover)
                                            <img src="{{ $book->cover }}" class="w-full h-full object-cover" alt="{{ $book->title }}">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center p-6 bg-gradient-to-br from-slate-700 to-slate-900 border-l-[4px] border-white/20">
                                                <p class="text-white text-center font-bold text-sm leading-tight">{{ $book->title }}</p>
                                            </div>
                                        @endif
                                        <div class="absolute inset-y-0 left-0 w-8 bg-gradient-to-r from-black/50 via-black/15 to-transparent pointer-events-none"></div>
                                        <div class="absolute inset-y-0 left-0 w-[2px] bg-gradient-to-b from-white/50 via-white/30 to-white/10 pointer-events-none"></div>
                                        <div class="absolute inset-y-0 left-[4px] w-[2px] bg-black/20 pointer-events-none"></div>
                                        <div class="absolute inset-y-0 left-[6px] w-[8px] bg-gradient-to-r from-black/10 to-transparent pointer-events-none"></div>
                                        <div class="absolute inset-0 bg-gradient-to-br from-white/15 via-white/5 to-transparent pointer-events-none"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-3 gap-4 text-center">
                        <div class="rounded-2xl border border-slate-100 bg-white px-3 py-4">
                            <div class="text-[10px] uppercase font-black text-slate-400 mb-1">Rating</div>
                            <div class="text-lg font-black text-slate-900">{{ number_format($book->rating ?? 0, 1) }}</div>
                        </div>
                        <div class="rounded-2xl border border-slate-100 bg-white px-3 py-4">
                            <div class="text-[10px] uppercase font-black text-slate-400 mb-1">Stok</div>
                            <div class="text-lg font-black text-slate-900">{{ $book->stock ?? 0 }}</div>
                        </div>
                        <div class="rounded-2xl border border-slate-100 bg-white px-3 py-4">
                            <div class="text-[10px] uppercase font-black text-slate-400 mb-1">Dilihat</div>
                            <div class="text-lg font-black text-slate-900">{{ $book->views ?? 0 }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-slate-400">
                        Detail Buku
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 leading-tight">{{ $book->title }}</h1>
                    <p class="text-lg text-slate-500 font-semibold">Oleh {{ $book->author }}</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="text-xs font-semibold text-[var(--app-primary)] bg-[var(--app-primary-50)] px-3 py-1 rounded-full">Durasi 10 Hari</span>
                        <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-3 py-1 rounded-full">Denda Rp 1.000/hari</span>
                    </div>
                </div>

                <div class="rounded-[28px] border border-slate-200 bg-white p-6">
                    <h4 class="text-slate-900 font-black uppercase text-xs tracking-widest mb-4">Sinopsis Buku</h4>
                    <p class="text-slate-600 leading-relaxed">{{ $book->description ?? 'Tidak ada deskripsi untuk buku ini.' }}</p>
                </div>

                <div class="rounded-[28px] border border-slate-200 bg-white p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="text-sm font-bold text-slate-900">Form Peminjaman</div>
                        <div class="text-xs text-slate-500">Pilih tanggal mulai</div>
                    </div>

                    @if(session('success'))
                        <div class="mb-4 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 font-semibold">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-4 rounded-2xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-700 font-semibold">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if ($errors->has('borrow_date'))
                        <div class="mb-4 rounded-2xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-700 font-semibold">
                            {{ $errors->first('borrow_date') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('student.loans.store', $book) }}" class="flex flex-col sm:flex-row gap-4 items-start">
                        @csrf
                        <div class="flex-1 w-full">
                            <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Tanggal Pinjam</label>
                            <input type="date" name="borrow_date" value="{{ old('borrow_date', now()->toDateString()) }}" min="{{ now()->toDateString() }}" class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 focus:ring-2 focus:ring-[var(--app-primary)] focus:border-transparent" required />
                            <p class="mt-2 text-xs text-slate-400">Batas pengembalian otomatis 10 hari dari tanggal pinjam.</p>
                        </div>
                        <button type="submit" class="w-full sm:w-auto bg-[var(--app-primary)] hover:bg-indigo-700 text-white font-black uppercase tracking-widest text-xs py-4 px-8 rounded-2xl shadow-xl shadow-indigo-100 transition-all transform active:scale-95 disabled:opacity-60 disabled:cursor-not-allowed" {{ $book->stock > 0 ? '' : 'disabled' }}>
                            {{ $book->stock > 0 ? 'Pinjam Buku' : 'Stok Habis' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
