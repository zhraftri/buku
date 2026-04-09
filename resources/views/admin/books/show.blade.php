<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-10 w-full max-w-6xl mx-auto space-y-8">
        
        <!-- Back Button & Breadcrumbs -->
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.books.index') }}" class="group inline-flex items-center gap-2 text-slate-400 hover:text-indigo-600 transition-colors">
                <div class="p-2 bg-white rounded-xl border border-slate-100 group-hover:border-indigo-100 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </div>
                <span class="text-sm font-black uppercase tracking-widest">Kembali</span>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Left Side: Cover Card -->
            <div class="lg:col-span-4 self-start">
                <div class="bg-white p-6 rounded-4xl border border-slate-100 shadow-sm sticky top-10">
                    <div class="aspect-3/4 bg-slate-50 rounded-3xl overflow-hidden border border-slate-100 shadow-inner group relative">
                        @if($book->cover)
                            <img src="{{ asset($book->cover) }}" class="w-full h-full object-cover shadow-2xl transition-transform duration-500 group-hover:scale-105">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-300 gap-3">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                <span class="text-xs font-black uppercase tracking-widest">No Cover Found</span>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-linear-to-t from-black/20 to-transparent pointer-events-none"></div>
                    </div>

                    <div class="mt-8 flex flex-col gap-3">
                        <a href="{{ route('admin.books.edit', $book) }}" class="flex items-center justify-center gap-3 w-full py-4 bg-indigo-600 text-white font-black rounded-2xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            Edit Detail Buku
                        </a>
                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="flex items-center justify-center gap-3 w-full py-4 bg-rose-50 text-rose-600 font-black rounded-2xl border border-rose-100 hover:bg-rose-600 hover:text-white transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Hapus Koleksi
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Side: Info Details -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Title & Header -->
                <div class="bg-white p-10 rounded-4xl border border-slate-100 shadow-sm overflow-hidden relative">
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-indigo-50/50 rounded-full blur-3xl"></div>
                    
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="px-4 py-1.5 bg-indigo-50 text-indigo-600 font-black text-[10px] uppercase tracking-[0.2em] rounded-full border border-indigo-100">
                                {{ $book->category->name ?? 'Uncategorized' }}
                            </span>
                            @if($book->stock > 0)
                                <span class="px-4 py-1.5 bg-emerald-50 text-emerald-600 font-black text-[10px] uppercase tracking-[0.2em] rounded-full border border-emerald-100">
                                    Tersedia
                                </span>
                            @else
                                <span class="px-4 py-1.5 bg-rose-50 text-rose-600 font-black text-[10px] uppercase tracking-[0.2em] rounded-full border border-rose-100">
                                    Stok Habis
                                </span>
                            @endif
                        </div>
                        <h1 class="text-4xl md:text-5xl font-black text-slate-800 leading-tight tracking-tight">{{ $book->title }}</h1>
                        <p class="text-xl font-bold text-slate-400 mt-4 leading-relaxed italic">Ditulis oleh <span class="text-slate-600">{{ $book->author }}</span></p>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-6">
                    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center">
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 text-center">Stok Unit</div>
                        <div class="text-3xl font-black text-indigo-600">{{ $book->stock }}</div>
                    </div>
                    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center">
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 text-center font-center">Halaman</div>
                        <div class="text-3xl font-black text-slate-800">{{ $book->pages ?? '-' }}</div>
                    </div>
                    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center">
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 text-center">ISBN</div>
                        <div class="text-[11px] font-black text-slate-800">{{ $book->isbn ?? '-' }}</div>
                    </div>
                    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center">
                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1 text-center">ID Buku</div>
                        <div class="text-3xl font-black text-slate-400">#{{ $book->id }}</div>
                    </div>
                </div>

                <!-- Meta Details & Description -->
                <div class="bg-white rounded-4xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">
                    <div class="p-8 border-b border-slate-50 flex items-center justify-between bg-linear-to-r from-slate-50/50 to-white">
                        <h3 class="text-base font-black text-slate-800 tracking-tight flex items-center gap-3">
                            <div class="w-1.5 h-6 bg-indigo-600 rounded-full"></div>
                            Sinopsis & Detail
                        </h3>
                    </div>
                    
                    <div class="p-10 space-y-8">
                        <div>
                            <p class="text-slate-600 leading-relaxed text-lg whitespace-pre-line font-medium italic">
                                "{!! !empty($book->description) ? nl2br(e($book->description)) : 'Tidak ada sinopsis untuk buku ini.' !!}"
                            </p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-6 border-t border-slate-50">
                            <div class="space-y-4">
                                <h4 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Penerbit</h4>
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-indigo-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    </div>
                                    <span class="text-base font-black text-slate-700">{{ $book->publisher ?? 'Informasi Tidak Tersedia' }}</span>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <h4 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Tahun Terbit</h4>
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-emerald-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <span class="text-base font-black text-slate-700">{{ $book->published_year ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
