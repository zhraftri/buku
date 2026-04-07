@props(['book'])

@once
<style>
    .book-wrapper {
        perspective: 1000px;
    }
    .book-3d {
        transform-style: preserve-3d;
        transition: transform 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
        transform-origin: left center;
        /* Serong sedikit banget sebelum di hover */
        transform: rotateY(-2deg);
    }
    .group:hover .book-3d {
        /* Saat dihover serongnya juga tidak terlalu ekstrem */
        transform: rotateY(-15deg) scale(1.1) translateX(-2px);
    }
    .book-pages {
        position: absolute;
        inset: 4px 2px 4px 0;
        background-color: #f3f4f6;
        border: 1px solid #e5e7eb;
        border-radius: 2px 8px 8px 2px;
        transform: translateZ(-5px) translateX(0);
        box-shadow: inset 4px 0 10px rgba(0,0,0,0.05);
        transition: transform 0.8s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.3s;
        opacity: 1; /* Always show slightly */
        z-index: -1;
    }
    .book-pages::before {
        content: '';
        position: absolute;
        top: 0; right: 2px; bottom: 0; left: 0;
        background: repeating-linear-gradient(to right, transparent, transparent 1px, rgba(0,0,0,0.04) 2px, transparent 3px);
    }
    .book-back {
        position: absolute;
        inset: 0;
        /* Ganti dengan plain color (putih bersih dengan border) */
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 2px 10px 10px 2px;
        transform: translateZ(-8px) translateX(0);
        box-shadow: 2px 2px 5px rgba(0,0,0,0.05);
        transition: transform 0.8s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.3s;
        opacity: 1; /* Always show slightly */
        z-index: -2;
    }
    .group:hover .book-pages {
        transform: translateZ(-5px) translateX(5px);
    }
    .group:hover .book-back {
        transform: translateZ(-8px) translateX(8px);
        box-shadow: 6px 6px 15px rgba(0,0,0,0.1);
    }
</style>
@endonce

<div class="flex flex-col h-full group transition-all duration-300">
    <a href="{{ route('book.show', $book->slug ?? $book->id) }}" class="group block mb-6 py-8 rounded-t-lg bg-gray-100">
        <div class="book-wrapper mx-auto w-[130px] h-[190px] sm:w-[150px] sm:h-[215px] md:w-[170px] md:h-[245px]">
            <div class="book-3d relative w-full h-full rounded-l-[3px] rounded-r-lg shadow-lg">
                <div class="book-back"></div>
                <div class="book-pages"></div>

                <div class="absolute inset-0 rounded-l-[3px] rounded-r-lg overflow-hidden z-10 bg-gray-300">
                    @if ($book->cover)
                        <img src="{{ $book->cover }}" class="w-full h-full object-cover" alt="{{ $book->title }}">
                    @else
                        <div class="w-full h-full flex items-center justify-center p-3 bg-gradient-to-br from-gray-700 to-gray-900 border-l-[3px] border-white/20">
                            <p class="text-white text-center font-bold text-xs leading-tight">{{ $book->title }}</p>
                        </div>
                    @endif

                    <!-- Spine binding shadow -->
                    <div class="absolute inset-y-0 left-0 w-6 bg-gradient-to-r from-black/50 via-black/15 to-transparent pointer-events-none"></div>
                    <!-- Spine outer edge highlight -->
                    <div class="absolute inset-y-0 left-0 w-[2px] bg-gradient-to-b from-white/50 via-white/30 to-white/10 pointer-events-none"></div>
                    <!-- Spine inner crease -->
                    <div class="absolute inset-y-0 left-[3px] w-[1.5px] bg-black/20 pointer-events-none"></div>
                    <!-- Spine soft shadow band -->
                    <div class="absolute inset-y-0 left-[5px] w-[6px] bg-gradient-to-r from-black/10 to-transparent pointer-events-none"></div>
                    <!-- Gloss sheen -->
                    <div class="absolute inset-0 bg-gradient-to-br from-white/15 via-white/5 to-transparent pointer-events-none"></div>
                </div>
            </div>
        </div>
    </a>

    <!-- Book Info Section -->
    <div class="flex flex-col flex-grow mt-auto">
        <div class="flex justify-between items-start mb-2">
            <span class="text-[10px] font-black uppercase tracking-widest text-[#4f46e5] bg-indigo-50 px-2 py-0.5 rounded">{{ $book->category ?? 'Umum' }}</span>
            <span class="text-[10px] font-bold {{ $book->stock > 0 ? 'text-green-600' : 'text-rose-600' }}">
                ● {{ $book->stock > 0 ? 'Tersedia' : 'Habis' }}
            </span>
        </div>

        <h3 class="font-extrabold text-slate-800 text-sm line-clamp-2 leading-tight mb-1 group-hover:text-[#4f46e5] transition-colors">
            {{ $book->title }}
        </h3>
        <p class="text-[11px] text-slate-500 font-medium mb-3 truncate">{{ $book->author }}</p>

        <div class="flex items-center gap-1 mb-4">
            <div class="flex text-yellow-400">
                @for($i = 1; $i <= 5; $i++)
                    <svg class="w-3 h-3 {{ $i <= floor($book->rating ?? 0) ? 'fill-current' : 'text-slate-200 fill-current' }}" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                @endfor
            </div>
            <span class="text-slate-400 text-[10px] font-bold">({{ $book->reviews_count ?? 0 }})</span>
        </div>

        <button class="w-full bg-[#4f46e5] hover:bg-indigo-700 text-white py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all shadow-lg shadow-indigo-100 flex items-center justify-center gap-2">
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
            Pinjam Buku
        </button>
    </div>
</div>
