<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-12">
        <div class="flex flex-col md:flex-row gap-12 items-center md:items-start text-center md:text-left">
            <!-- Book Card (Large) -->
            <div class="shrink-0">
                <x-book-card :book="$book" :large="true" />
            </div>
            
            <!-- Book Details -->
            <div class="flex-grow pt-4">
                <div class="mb-6">
                    <span class="text-xs font-black uppercase tracking-widest text-[#4f46e5] bg-indigo-50 px-3 py-1 rounded-full border border-indigo-100">{{ $book->category ?? 'Umum' }}</span>
                </div>
                
                <h1 class="text-4xl font-black text-slate-900 mb-2 leading-tight">{{ $book->title }}</h1>
                <p class="text-xl text-slate-500 font-bold mb-8">Oleh {{ $book->author }}</p>
                
                <div class="grid grid-cols-3 gap-6 mb-10">
                    <div class="bg-white p-4 rounded-3xl border border-slate-100 shadow-sm text-center">
                        <div class="text-[10px] uppercase font-black text-slate-400 mb-1">Rating</div>
                        <div class="text-xl font-black text-slate-900">{{ number_format($book->rating ?? 0, 1) }}</div>
                    </div>
                    <div class="bg-white p-4 rounded-3xl border border-slate-100 shadow-sm text-center">
                        <div class="text-[10px] uppercase font-black text-slate-400 mb-1">Stok</div>
                        <div class="text-xl font-black text-slate-900">{{ $book->stock ?? 0 }}</div>
                    </div>
                    <div class="bg-white p-4 rounded-3xl border border-slate-100 shadow-sm text-center">
                        <div class="text-[10px] uppercase font-black text-slate-400 mb-1">Dilihat</div>
                        <div class="text-xl font-black text-slate-900">{{ $book->views ?? 0 }}</div>
                    </div>
                </div>
                
                <div class="prose prose-slate max-w-none mb-10">
                    <h4 class="text-slate-900 font-black uppercase text-xs tracking-widest mb-4">Sinopsis Buku</h4>
                    <p class="text-slate-600 leading-relaxed">{{ $book->description ?? 'Tidak ada deskripsi untuk buku ini.' }}</p>
                </div>
                
                <div class="flex gap-4">
                    <button class="flex-grow bg-[#4f46e5] hover:bg-indigo-700 text-white font-black uppercase tracking-widest text-sm py-4 px-8 rounded-2xl shadow-xl shadow-indigo-100 transition-all transform active:scale-95">
                        Pinjam Buku Sekarang
                    </button>
                    <button class="bg-white hover:bg-slate-50 text-slate-900 border border-slate-200 font-black py-4 px-6 rounded-2xl transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Back Button -->
        <div class="mt-20 pt-8 border-t border-slate-100">
            <a href="{{ route('student.home') }}" class="text-slate-400 hover:text-[#4f46e5] font-bold text-sm flex items-center gap-2 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Beranda
            </a>
        </div>
    </div>
</x-app-layout>
