<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-10 w-full max-w-7xl mx-auto space-y-8">
        
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Kelola Koleksi Buku</h1>
                <p class="text-slate-500 mt-1 font-medium italic">Manajemen seluruh pustaka buku yang tersedia.</p>
            </div>
            <a href="{{ route('admin.books.create') }}" class="group inline-flex items-center gap-2.5 px-6 py-3.5 bg-indigo-600 text-white font-black text-sm rounded-2xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all duration-300">
                <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                Tambah Buku Baru
            </a>
        </div>

        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" 
                 class="flex items-center justify-between p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-emerald-100 rounded-xl">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="text-sm font-black">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-400 hover:text-emerald-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        <!-- Search and Filter Card -->
        <div class="bg-white rounded-4xl border border-slate-100 shadow-sm p-6 overflow-hidden">
            <form action="{{ route('admin.books.index') }}" method="GET" class="flex flex-col md:flex-row items-end gap-6">
                <!-- Search Input Group -->
                <div class="flex-1 w-full space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Cari Koleksi</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-indigo-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="block w-full pl-11 pr-4 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl focus:ring-0 text-sm font-bold text-slate-700 placeholder-slate-400 transition-all shadow-inner" 
                               placeholder="Judul buku, nama penulis, atau ISBN...">
                    </div>
                </div>

                <!-- Category Filter Group -->
                <div class="w-full md:w-56 space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Kategori</label>
                    <div class="relative">
                        <select name="category_id" onchange="this.form.submit()" 
                                class="appearance-none block w-full px-5 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl focus:ring-0 text-sm font-bold text-slate-700 transition-all shadow-inner cursor-pointer">
                            <option value="">Semua Gendre</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Availability Filter Group -->
                <div class="w-full md:w-56 space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Ketersediaan</label>
                    <div class="relative">
                        <select name="availability" onchange="this.form.submit()" 
                                class="appearance-none block w-full px-5 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl focus:ring-0 text-sm font-bold text-slate-700 transition-all shadow-inner cursor-pointer">
                            <option value="">Status Stok</option>
                            <option value="available" {{ request('availability') === 'available' ? 'selected' : '' }}>Tersedia</option>
                            <option value="out_of_stock" {{ request('availability') === 'out_of_stock' ? 'selected' : '' }}>Habis</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Reset Button -->
                @if(request()->anyFilled(['search', 'category_id', 'availability']))
                <div class="pb-0.5">
                    <a href="{{ route('admin.books.index') }}" class="inline-flex items-center justify-center p-4 bg-rose-50 text-rose-500 hover:bg-rose-600 hover:text-white rounded-2xl transition-all duration-300 shadow-sm border border-rose-100" title="Reset Semua Filter">
                        <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                </div>
                @endif
            </form>
        </div>

        <!-- Books Table Card -->
        <div class="bg-white rounded-4xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Katalog Buku</th>
                            <th class="px-8 py-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Stok Tersedia</th>
                            <th class="px-8 py-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 text-right">Manajemen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($books as $book)
                        <tr class="hover:bg-slate-50/40 transition-all duration-200 group cursor-pointer" 
                            onclick="if(!event.target.closest('button') && !event.target.closest('a')) window.location='{{ route('admin.books.show', $book) }}'">
                            <td class="px-8 py-7">
                                <div class="flex items-center gap-7">
                                    <div class="relative w-16 h-24 bg-slate-100 rounded-2xl overflow-hidden border border-slate-100 shrink-0 shadow-sm transition-all duration-300 group-hover:shadow-indigo-100 group-hover:shadow-xl group-hover:-translate-y-1">
                                        @if($book->cover)
                                            <img src="{{ asset($book->cover) }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="overflow-hidden">
                                        <div class="flex items-center gap-3 mb-2">
                                            <span class="px-3 py-1 bg-indigo-50 text-indigo-600 font-black text-[9px] uppercase tracking-[0.2em] rounded-lg border border-indigo-100/50">
                                                {{ $book->category->name ?? 'Uncategorized' }}
                                            </span>
                                            <span class="text-[9px] font-black text-slate-300 uppercase tracking-widest">UID: #{{ str_pad($book->id, 4, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <div class="text-xl font-black text-slate-800 group-hover:text-indigo-600 transition-colors leading-tight mb-1.5">{{ $book->title }}</div>
                                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-widest flex items-center gap-2">
                                            <span class="text-slate-500">Oleh {{ $book->author }}</span>
                                            <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                            <span>ISBN: {{ $book->isbn ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-7 text-center">
                                <div class="inline-flex flex-col items-center">
                                    <span class="text-2xl font-black tracking-tighter {{ $book->stock > 0 ? 'text-emerald-500' : 'text-rose-500' }}">{{ $book->stock }}</span>
                                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] mt-0.5">Eksemplar</span>
                                </div>
                            </td>
                            <td class="px-8 py-7 text-right">
                                <div class="flex justify-end items-center gap-3">
                                    <a href="{{ route('admin.books.edit', $book) }}" class="p-3.5 text-indigo-500 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all duration-300" title="Edit Buku">
                                        <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-3.5 text-rose-500 hover:bg-rose-50 hover:text-rose-600 rounded-2xl transition-all duration-300" title="Hapus Buku">
                                            <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="px-8 py-24 text-center">
                                <div class="flex flex-col items-center gap-4">
                                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center text-slate-200">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-base font-black text-slate-800">Buku tidak ditemukan</p>
                                        <p class="text-sm font-medium text-slate-400 italic text-center">Coba sesuaikan kata kunci pencarian atau filter Anda.</p>
                                    </div>
                                    <a href="{{ route('admin.books.index') }}" class="mt-2 px-6 py-2.5 bg-indigo-50 text-indigo-600 font-extrabold text-xs uppercase tracking-widest rounded-xl hover:bg-indigo-600 hover:text-white transition-all duration-300">Reset Semua Filter</a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination Section -->
        @if($books->hasPages())
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-4">
            {{ $books->appends(request()->all())->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
