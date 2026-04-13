<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-2 border-b border-slate-100">
            <div>
                <h1 class="text-4xl font-black text-slate-900 tracking-tight">Peminjaman <span class="text-[var(--app-primary)]">Saya</span></h1>
                <p class="text-slate-500 font-medium mt-2 italic">Kelola koleksi yang kamu baca dan pantau batas pengembalian buku.</p>
            </div>
            <a href="{{ route('student.katalog') }}" class="group inline-flex items-center gap-3 px-6 py-3.5 bg-[var(--app-primary)] text-white font-black text-sm rounded-2xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all transform active:scale-95">
                <svg class="w-5 h-5 group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                Cari Buku Lagi
            </a>
        </div>

        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" class="flex items-center justify-between p-5 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-emerald-100 rounded-xl">
                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <span class="text-sm font-black">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-400 hover:text-emerald-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        @endif

        <!-- Active Loans Section -->
        <section class="space-y-6">
            <div class="flex items-center gap-3">
                <div class="w-1.5 h-6 bg-[var(--app-primary)] rounded-full"></div>
                <h2 class="text-2xl font-black text-slate-800">Sedang Dipinjam</h2>
                <span class="px-3 py-1 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-lg">{{ $activeLoans->count() }} BUKU</span>
            </div>

            @if($activeLoans->isEmpty())
                <div class="bg-white rounded-4xl p-16 text-center border-2 border-dashed border-slate-100 flex flex-col items-center">
                    <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center text-slate-200 mb-6">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Belum ada buku yang dipinjam</h3>
                    <p class="text-slate-500 font-medium max-w-sm">Jelajahi perpustakaan kami dan mulai pinjam buku pertama kamu hari ini!</p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($activeLoans as $loan)
                        @php
                            $dueDate = \Carbon\Carbon::parse($loan->due_date)->startOfDay();
                            $borrowDate = \Carbon\Carbon::parse($loan->borrow_date)->startOfDay();
                            $today = \Carbon\Carbon::today();
                            $lateDays = $today->gt($dueDate) ? $dueDate->diffInDays($today) : 0;
                            $fine = $lateDays * 1000;
                            $totalDays = $borrowDate->diffInDays($dueDate) ?: 1;
                            $currentDays = $borrowDate->diffInDays($today);
                            $progress = min(100, max(0, ($currentDays / $totalDays) * 100));
                        @endphp
                        <div class="group bg-white rounded-4xl border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-indigo-100/50 transition-all duration-300 flex flex-col overflow-hidden @if($lateDays > 0) border-rose-100 @endif">
                            <!-- Card Header - Book Cover and Status -->
                            <div class="p-6 flex gap-5">
                                <div class="relative w-24 h-36 flex-shrink-0 group-hover:-translate-y-2 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-slate-200 rounded-2xl shadow-lg overflow-hidden">
                                        @if($loan->book->cover)
                                            <img src="{{ $loan->book->cover }}" alt="{{ $loan->book->title }}" class="w-full h-full object-cover" />
                                        @else
                                            <div class="w-full h-full flex items-center justify-center p-3 text-center bg-gradient-to-br from-slate-700 to-slate-900 border-l-[3px] border-white/20">
                                                <span class="text-white text-[10px] font-black uppercase leading-tight">{{ $loan->book->title }}</span>
                                            </div>
                                        @endif
                                        <div class="absolute inset-y-0 left-0 w-3 bg-gradient-to-r from-black/30 to-transparent"></div>
                                    </div>
                                </div>

                                <div class="flex flex-col justify-between py-1">
                                    <div>
                                        <span class="text-[9px] font-black uppercase tracking-widest text-[var(--app-primary)] bg-indigo-50 px-2.5 py-1 rounded-lg mb-2 inline-block">{{ $loan->book->category?->name ?? 'Default' }}</span>
                                        <h3 class="text-lg font-black text-slate-800 line-clamp-2 leading-snug group-hover:text-[var(--app-primary)] transition-colors">{{ $loan->book->title }}</h3>
                                        <p class="text-xs text-slate-400 font-bold mt-1 italic">{{ $loan->book->author }}</p>
                                    </div>

                                    @if($loan->status === 'pending_return')
                                        <span class="flex items-center gap-1.5 text-[10px] font-bold text-amber-600 animate-pulse">
                                            <div class="w-1.5 h-1.5 bg-amber-500 rounded-full"></div>
                                            Menunggu Verifikasi
                                        </span>
                                    @elseif($lateDays > 0)
                                        <span class="flex items-center gap-1.5 text-[10px] font-bold text-rose-600">
                                            <div class="w-1.5 h-1.5 bg-rose-500 rounded-full"></div>
                                            Terlambat {{ $lateDays }} Hari
                                        </span>
                                    @else
                                        <span class="flex items-center gap-1.5 text-[10px] font-bold text-emerald-600">
                                            <div class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></div>
                                            Aktif Dipinjam
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Progress Section -->
                            <div class="px-6 pb-2">
                                <div class="flex justify-between items-center mb-1.5">
                                    <span class="text-[9px] font-black uppercase tracking-widest text-slate-400">Durasi Pinjam</span>
                                    <span class="text-[9px] font-black text-slate-500">{{ 10 - $currentDays }} Hari Tersisa</span>
                                </div>
                                <div class="h-1.5 w-full bg-slate-50 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-500 @if($lateDays > 0) bg-rose-500 @elseif($progress > 80) bg-amber-500 @else bg-[var(--app-primary)] @endif" style="width: {{ $progress }}%"></div>
                                </div>
                            </div>

                            <!-- Info Grid -->
                            <div class="p-6 grid grid-cols-2 gap-4">
                                <div class="space-y-1">
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Pinjam</p>
                                    <p class="text-xs font-black text-slate-700">{{ $borrowDate->format('d M Y') }}</p>
                                </div>
                                <div class="space-y-1">
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Tempo</p>
                                    <p class="text-xs font-black @if($lateDays > 0) text-rose-600 @else text-slate-700 @endif">{{ $dueDate->format('d M Y') }}</p>
                                </div>
                                <div class="col-span-2 pt-3 border-t border-slate-50 flex items-center justify-between">
                                    <div>
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Denda</p>
                                        <p class="text-sm font-black @if($fine > 0) text-rose-600 @else text-emerald-500 @endif">Rp {{ number_format($fine, 0, ',', '.') }}</p>
                                    </div>
                                    @if($loan->status !== 'pending_return')
                                        <form method="POST" action="{{ route('student.loans.return', $loan) }}">
                                            @csrf
                                            <button type="submit" class="px-5 py-2.5 bg-indigo-50 text-[var(--app-primary)] text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-[var(--app-primary)] hover:text-white transition-all transform active:scale-95">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @else
                                        <span class="px-5 py-2.5 bg-slate-50 text-slate-400 text-[10px] font-black uppercase tracking-widest rounded-xl border border-slate-100 cursor-not-allowed">
                                            Proses...
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Loan History Section -->
        <section class="space-y-6 pt-4">
            <div class="flex items-center gap-3">
                <div class="w-1.5 h-6 bg-slate-300 rounded-full"></div>
                <h2 class="text-2xl font-black text-slate-800">Riwayat Selesai</h2>
                <span class="px-3 py-1 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-lg">{{ $historyLoans->count() }} TOTAL</span>
            </div>

            @if($historyLoans->isEmpty())
                <div class="bg-slate-50 rounded-4xl p-10 text-center border border-slate-100">
                    <p class="text-slate-400 font-bold italic text-sm">Belum ada riwayat peminjaman yang tercatat.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($historyLoans as $loan)
                        <div class="group bg-white rounded-3xl border border-slate-100 p-5 flex flex-col sm:flex-row sm:items-center gap-6 hover:border-indigo-100 transition-all">
                            <div class="flex items-center gap-5 sm:flex-1">
                                <div class="w-12 h-16 bg-slate-100 rounded-xl overflow-hidden flex-shrink-0 shadow-sm">
                                    @if($loan->book->cover)
                                        <img src="{{ $loan->book->cover }}" alt="{{ $loan->book->title }}" class="w-full h-full object-cover" />
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-slate-200">
                                            <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-slate-800 text-sm truncate group-hover:text-[var(--app-primary)] transition-colors">{{ $loan->book->title }}</h4>
                                    <p class="text-xs text-slate-400 italic">{{ $loan->book->author }}</p>
                                    <div class="flex items-center gap-3 mt-1">
                                        <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ \Carbon\Carbon::parse($loan->borrow_date)->format('d M') }} - {{ \Carbon\Carbon::parse($loan->returned_date)->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between sm:justify-end gap-8 border-t sm:border-t-0 pt-4 sm:pt-0 border-slate-100">
                                <div class="text-right">
                                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Total Denda</p>
                                    <p class="text-xs font-black @if($loan->fine > 0) text-rose-500 @else text-emerald-500 @endif">
                                        Rp {{ number_format($loan->fine ?? 0, 0, ',', '.') }}
                                    </p>
                                </div>
                                <div class="px-4 py-2 bg-emerald-50 text-emerald-600 text-[10px] font-black uppercase tracking-widest rounded-xl border border-emerald-100">
                                    Selesai
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
