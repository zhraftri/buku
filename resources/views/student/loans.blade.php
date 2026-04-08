<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900">Peminjaman Saya</h1>
                <p class="text-slate-500">Lihat status peminjaman aktif dan riwayat pengembalian.</p>
            </div>
            <a href="{{ route('student.katalog') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-2xl bg-[var(--app-primary)] text-white text-sm font-bold hover:bg-indigo-700 transition">
                Cari Buku Lain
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

        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-slate-900">Sedang Dipinjam</h2>
                <span class="text-sm text-slate-500">{{ $activeLoans->count() }} buku</span>
            </div>

            @if($activeLoans->isEmpty())
                <div class="rounded-3xl border border-dashed border-slate-200 bg-white p-10 text-center">
                    <p class="text-slate-500">Belum ada peminjaman aktif.</p>
                </div>
            @else
                <div class="grid gap-4">
                    @foreach($activeLoans as $loan)
                        @php
                            $dueDate = \Carbon\Carbon::parse($loan->due_date)->startOfDay();
                            $today = \Carbon\Carbon::today();
                            $lateDays = $today->gt($dueDate) ? $dueDate->diffInDays($today) : 0;
                            $fine = $lateDays * 1000;
                            $daysLeft = $today->lte($dueDate) ? $today->diffInDays($dueDate) : 0;
                        @endphp
                        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm flex flex-col lg:flex-row lg:items-center gap-6">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-24 rounded-2xl bg-slate-100 overflow-hidden flex items-center justify-center text-xs font-bold text-slate-400">
                                    @if($loan->book->cover)
                                        <img src="{{ $loan->book->cover }}" alt="{{ $loan->book->title }}" class="w-full h-full object-cover" />
                                    @else
                                        Buku
                                    @endif
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-slate-900">{{ $loan->book->title }}</div>
                                    <div class="text-xs text-slate-500">{{ $loan->book->author }}</div>
                                    <div class="mt-2 inline-flex items-center gap-2 text-[10px] font-semibold text-[var(--app-primary)] bg-[var(--app-primary-50)] px-2 py-1 rounded-full">
                                        {{ $loan->book->category?->name ?? 'Umum' }}
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-4 text-xs text-slate-500">
                                <div>
                                    <div class="font-semibold text-slate-700">Tanggal Pinjam</div>
                                    <div>{{ \Carbon\Carbon::parse($loan->borrow_date)->format('d M Y') }}</div>
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-700">Jatuh Tempo</div>
                                    <div>{{ $dueDate->format('d M Y') }}</div>
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-700">Status</div>
                                    <div>
                                        @if($loan->status === 'pending_return')
                                            <span class="text-amber-600 font-semibold italic">Menunggu Verifikasi</span>
                                        @elseif($lateDays > 0)
                                            <span class="text-rose-600 font-semibold">Terlambat {{ $lateDays }} hari</span>
                                        @else
                                            <span class="text-emerald-600 font-semibold">Sisa {{ $daysLeft }} hari</span>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-700">Estimasi Denda</div>
                                    <div class="font-semibold {{ $fine > 0 ? 'text-rose-600' : 'text-slate-700' }}">Rp {{ number_format($fine, 0, ',', '.') }}</div>
                                </div>
                            </div>

                            @if($loan->status === 'pending_return')
                                <div class="lg:ml-auto">
                                    <span class="inline-flex items-center justify-center px-5 py-2.5 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 text-xs font-bold uppercase tracking-widest gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        Menunggu Verifikasi
                                    </span>
                                </div>
                            @else
                                <form method="POST" action="{{ route('student.loans.return', $loan) }}" class="lg:ml-auto">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center justify-center px-5 py-2.5 rounded-2xl bg-[var(--app-primary)] text-white text-xs font-bold uppercase tracking-widest hover:bg-indigo-700 transition">
                                        Kembalikan
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-slate-900">Riwayat Peminjaman</h2>
                <span class="text-sm text-slate-500">{{ $historyLoans->count() }} buku</span>
            </div>

            @if($historyLoans->isEmpty())
                <div class="rounded-3xl border border-dashed border-slate-200 bg-white p-10 text-center">
                    <p class="text-slate-500">Belum ada riwayat peminjaman.</p>
                </div>
            @else
                <div class="grid gap-4">
                    @foreach($historyLoans as $loan)
                        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm flex flex-col lg:flex-row lg:items-center gap-6">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-24 rounded-2xl bg-slate-100 overflow-hidden flex items-center justify-center text-xs font-bold text-slate-400">
                                    @if($loan->book->cover)
                                        <img src="{{ $loan->book->cover }}" alt="{{ $loan->book->title }}" class="w-full h-full object-cover" />
                                    @else
                                        Buku
                                    @endif
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-slate-900">{{ $loan->book->title }}</div>
                                    <div class="text-xs text-slate-500">{{ $loan->book->author }}</div>
                                    <div class="mt-2 inline-flex items-center gap-2 text-[10px] font-semibold text-[var(--app-primary)] bg-[var(--app-primary-50)] px-2 py-1 rounded-full">
                                        {{ $loan->book->category?->name ?? 'Umum' }}
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-4 text-xs text-slate-500">
                                <div>
                                    <div class="font-semibold text-slate-700">Tanggal Pinjam</div>
                                    <div>{{ \Carbon\Carbon::parse($loan->borrow_date)->format('d M Y') }}</div>
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-700">Dikembalikan</div>
                                    <div>{{ \Carbon\Carbon::parse($loan->returned_date)->format('d M Y') }}</div>
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-700">Denda</div>
                                    <div class="font-semibold {{ $loan->fine > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                                        Rp {{ number_format($loan->fine ?? 0, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>

                            <div class="lg:ml-auto text-xs font-semibold text-emerald-600 bg-emerald-50 border border-emerald-100 px-3 py-2 rounded-full">
                                Selesai
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
