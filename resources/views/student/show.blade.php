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
                                ● {{ ($book->stock ?? 0) > 0 ? 'Tersedia (' . $book->stock . ' buku)' : 'Stok Habis' }}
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

                </div>
            </div>

            <div class="space-y-6">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-slate-400">
                        Detail Buku
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 leading-tight">{{ $book->title }}</h1>
                    <p class="text-lg text-slate-500 font-semibold">{{ $book->author }}</p>
                </div>

                <div class="rounded-[28px] border border-slate-200 bg-white p-6 space-y-6">
                    <div class="space-y-4">
                        <h4 class="text-slate-900 font-black uppercase text-xs tracking-widest flex items-center gap-2">
                             <svg class="w-4 h-4 text-[var(--app-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                             Sinopsis Buku
                        </h4>
                        <div x-data="{ expanded: false }">
                            <p class="text-slate-600 leading-relaxed text-sm">
                                <span x-show="!expanded">{{ Str::limit($book->description, 200) }}</span>
                                <span x-show="expanded" x-cloak>{{ $book->description }}</span>
                            </p>
                            @if(strlen($book->description) > 200)
                                <button @click="expanded = !expanded" class="text-xs font-bold text-[var(--app-primary)] hover:underline mt-2 focus:outline-none">
                                    <span x-show="!expanded">Baca Selengkapnya</span>
                                    <span x-show="expanded" x-cloak>Sembunyikan</span>
                                </button>
                            @endif
                        </div>
                    </div>

                    <hr class="border-slate-100">

                    <div class="space-y-4">
                        <h4 class="text-slate-900 font-black uppercase text-xs tracking-widest flex items-center gap-2">
                             <svg class="w-4 h-4 text-[var(--app-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                             Informasi Detail
                        </h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4">
                             <div class="flex justify-between items-center py-1 border-b border-slate-50">
                                 <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Penerbit</span>
                                 <span class="text-xs font-black text-slate-700">{{ $book->publisher ?? '-' }}</span>
                             </div>
                             <div class="flex justify-between items-center py-1 border-b border-slate-50">
                                 <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">ISBN</span>
                                 <span class="text-xs font-black text-slate-700">{{ $book->isbn ?? '-' }}</span>
                             </div>
                             <div class="flex justify-between items-center py-1 border-b border-slate-50">
                                 <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Halaman</span>
                                 <span class="text-xs font-black text-slate-700">{{ $book->pages ?? '-' }} hlm</span>
                             </div>
                             <div class="flex justify-between items-center py-1 border-b border-slate-50">
                                 <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Kategori</span>
                                 <span class="text-xs font-black text-slate-700">{{ $book->category?->name ?? 'Umum' }}</span>
                             </div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <button title="Tambah ke Favorit" class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-2xl border-2 border-rose-100 bg-rose-50/30 text-rose-500 hover:bg-rose-500 hover:text-white transition-all transform active:scale-90 group/fav shadow-sm">
                        <svg class="w-6 h-6 fill-none group-hover/fav:fill-current" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </button>
                    <button title="Tambah ke List Bacaan" class="flex-shrink-0 flex items-center justify-center w-14 h-14 rounded-2xl border-2 border-indigo-100 bg-indigo-50/30 text-[var(--app-primary)] hover:bg-[var(--app-primary)] hover:text-white transition-all transform active:scale-90 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </button>
                    @php
                        $checkoutRoute = (auth()->user()->role === 'admin') 
                            ? route('admin.loans.create', ['book_id' => $book->id])
                            : route('student.loans.checkout', $book);
                    @endphp
                    <a href="{{ ($book->stock > 0) ? $checkoutRoute : '#' }}"
                       class="flex-grow bg-[var(--app-primary)] hover:bg-indigo-700 text-white font-black uppercase tracking-widest text-sm py-4 px-8 rounded-2xl shadow-xl shadow-indigo-100 transition-all transform active:scale-95 flex items-center justify-center gap-3 {{ $book->stock > 0 ? '' : 'opacity-60 cursor-not-allowed grayscale pointer-events-none' }}">
                        @if($book->stock > 0)
                            Pinjam Sekarang
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        @else
                            Stok Habis
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
