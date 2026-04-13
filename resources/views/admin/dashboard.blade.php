<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-10 w-full max-w-7xl mx-auto space-y-10">

        <!-- Header / Greeting -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Dashboard Admin</h1>
                <p class="text-slate-500 mt-1 font-medium italic">Selamat datang kembali, {{ auth()->user()->name }}. Ini ringkasan perpustakaan hari ini.</p>
            </div>
            <div class="flex items-center gap-3 bg-white p-2 rounded-2xl shadow-sm border border-slate-100">
                <div class="bg-indigo-50 text-indigo-600 p-2.5 rounded-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div class="pr-3">
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal Hari Ini</div>
                    <div class="text-sm font-bold text-slate-700">{{ now()->translatedFormat('d F Y') }}</div>
                </div>
            </div>
        </div>

        <!-- Quick Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Buku -->
            <div class="relative overflow-hidden bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                <div class="relative flex items-center gap-4">
                    <div class="p-3.5 bg-indigo-600 text-white rounded-2xl shadow-lg shadow-indigo-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-400 uppercase tracking-wider">Total Buku</div>
                        <div class="text-3xl font-black text-slate-800">{{ number_format($totalBooks) }}</div>
                    </div>
                </div>
                <a href="{{ route('admin.books.index') }}" class="mt-4 flex items-center gap-1 text-xs font-bold text-indigo-600 hover:text-indigo-700 transition-colors">
                    Lihat Semua <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            <!-- Total Siswa -->
            <div class="relative overflow-hidden bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-purple-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                <div class="relative flex items-center gap-4">
                    <div class="p-3.5 bg-purple-600 text-white rounded-2xl shadow-lg shadow-purple-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-400 uppercase tracking-wider">Total Siswa</div>
                        <div class="text-3xl font-black text-slate-800">{{ number_format($totalStudents) }}</div>
                    </div>
                </div>
                <a href="{{ route('admin.students.index') }}" class="mt-4 flex items-center gap-1 text-xs font-bold text-purple-600 hover:text-purple-700 transition-colors">
                    Kelola Siswa <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            <!-- Peminjaman Aktif -->
            <div class="relative overflow-hidden bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                <div class="relative flex items-center gap-4">
                    <div class="p-3.5 bg-amber-500 text-white rounded-2xl shadow-lg shadow-amber-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 7h10M7 12h10M7 17h6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"></path></svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-400 uppercase tracking-wider">Dipinjam</div>
                        <div class="text-3xl font-black text-slate-800">{{ number_format($activeLoansCount) }}</div>
                    </div>
                </div>
                <a href="{{ route('admin.loans.index') }}?status=borrowed" class="mt-4 flex items-center gap-1 text-xs font-bold text-amber-600 hover:text-amber-700 transition-colors">
                    Lihat Detail <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            <!-- Menunggu Verifikasi -->
            <div class="relative overflow-hidden bg-white p-6 rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow group">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-rose-50 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                <div class="relative flex items-center gap-4">
                    <div class="p-3.5 {{ $pendingReturnsCount > 0 ? 'bg-rose-500 animate-pulse' : 'bg-rose-500' }} text-white rounded-2xl shadow-lg shadow-rose-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-400 uppercase tracking-wider">Perlu Verifikasi</div>
                        <div class="text-3xl font-black text-slate-800">{{ number_format($pendingReturnsCount) }}</div>
                    </div>
                </div>
                <a href="{{ route('admin.loans.pending') }}" class="mt-4 flex items-center gap-1 text-xs font-bold text-rose-600 hover:text-rose-700 transition-colors">
                    Selesaikan <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>

        <!-- Quick Management Section -->
        <div class="space-y-4">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] px-2">Akses Manajemen</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <a href="{{ route('admin.loans.create') }}" class="group relative flex items-center gap-4 p-6 bg-white hover:bg-indigo-600 rounded-4xl border border-slate-100 shadow-sm transition-all duration-300 overflow-hidden">
                    <div class="absolute -right-2 -bottom-2 w-16 h-16 bg-indigo-50 group-hover:bg-indigo-500 opacity-20 rounded-full transition-colors"></div>
                    <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center shadow-lg shadow-indigo-100 group-hover:bg-white group-hover:text-indigo-600 transition-all duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <div class="relative">
                        <span class="block text-sm font-black text-slate-800 group-hover:text-white transition-colors">Buat Pinjaman</span>
                        <span class="block text-[10px] font-bold text-slate-400 group-hover:text-indigo-100 uppercase tracking-wider transition-colors">Input Manual</span>
                    </div>
                    <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                    </div>
                </a>

                <a href="{{ route('admin.books.create') }}" class="group relative flex items-center gap-4 p-6 bg-white hover:bg-emerald-600 rounded-4xl border border-slate-100 shadow-sm transition-all duration-300 overflow-hidden">
                    <div class="absolute -right-2 -bottom-2 w-16 h-16 bg-emerald-50 group-hover:bg-emerald-500 opacity-20 rounded-full transition-colors"></div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center shadow-lg shadow-emerald-100 group-hover:bg-white group-hover:text-emerald-600 transition-all duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div class="relative">
                        <span class="block text-sm font-black text-slate-800 group-hover:text-white transition-colors">Tambah Buku</span>
                        <span class="block text-[10px] font-bold text-slate-400 group-hover:text-emerald-100 uppercase tracking-wider transition-colors">Manajemen Koleksi</span>
                    </div>
                    <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                    </div>
                </a>

                <a href="{{ route('admin.students.create') }}" class="group relative flex items-center gap-4 p-6 bg-white hover:bg-purple-600 rounded-4xl border border-slate-100 shadow-sm transition-all duration-300 overflow-hidden">
                    <div class="absolute -right-2 -bottom-2 w-16 h-16 bg-purple-50 group-hover:bg-purple-500 opacity-20 rounded-full transition-colors"></div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-600 text-white flex items-center justify-center shadow-lg shadow-purple-100 group-hover:bg-white group-hover:text-purple-600 transition-all duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div class="relative">
                        <span class="block text-sm font-black text-slate-800 group-hover:text-white transition-colors">Daftarkan Siswa</span>
                        <span class="block text-[10px] font-bold text-slate-400 group-hover:text-purple-100 uppercase tracking-wider transition-colors">Akses Pengguna</span>
                    </div>
                    <div class="ml-auto opacity-0 group-hover:opacity-100 transition-opacity">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                    </div>
                </a>
            </div>
        </div>

        <!-- Recent Transactions Column (Full Width) -->
        <div class="bg-white rounded-4xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="p-8 border-b border-slate-50 flex items-center justify-between bg-linear-to-r from-slate-50/50 to-white">
                        <div>
                            <h2 class="text-xl font-black text-slate-800 tracking-tight">Transaksi Terbaru</h2>
                        </div>
                        <a href="{{ route('admin.loans.index') }}" class="group flex items-center gap-2 text-xs font-black text-indigo-600 bg-indigo-50 hover:bg-indigo-600 hover:text-white px-4 py-2.5 rounded-xl transition-all duration-300">
                            Lihat Semua
                            <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/30">
                                    <th class="px-8 py-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Peminjam</th>
                                    <th class="px-8 py-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Buku</th>
                                    <th class="px-8 py-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Durasi</th>
                                    <th class="px-8 py-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Denda</th>
                                    <th class="px-8 py-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @forelse($recentLoans as $loan)
                                <tr class="hover:bg-slate-50/50 transition-all duration-200 group">
                                    <td class="px-8 py-5">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center overflow-hidden border-2 border-white shadow-sm">
                                                @if($loan->user->avatar)
                                                    <img src="{{ asset($loan->user->avatar) }}" class="w-full h-full object-cover">
                                                @else
                                                    <span class="font-black text-sm">{{ substr($loan->user->name, 0, 1) }}</span>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="text-sm font-black text-slate-800 group-hover:text-indigo-600 transition-colors">{{ $loan->user->name }}</div>
                                                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $loan->user->nisn ?? 'STUDENT' }} • {{ $loan->user->kelas ?? '-' }} {{ $loan->user->jurusan ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5">
                                        <div class="flex items-center gap-4 max-w-xs">
                                            <div class="w-8 h-10 bg-slate-100 rounded-lg overflow-hidden border border-slate-100 shrink-0 shadow-sm group-hover:shadow-md transition-shadow">
                                                @if($loan->book->cover)
                                                    <img src="{{ asset($loan->book->cover) }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="text-sm font-bold text-slate-600 group-hover:text-slate-800 transition-colors line-clamp-2 leading-snug">{{ $loan->book->title }}</div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-center">
                                        <div class="inline-flex items-center gap-3">
                                            <div class="flex flex-col items-center">
                                                <span class="text-[9px] font-black text-slate-300 uppercase tracking-widest mb-0.5">Mulai</span>
                                                <span class="text-xs font-black text-slate-700">{{ \Carbon\Carbon::parse($loan->borrow_date)->translatedFormat('d M') }}</span>
                                            </div>
                                            <div class="w-4 h-px bg-slate-200"></div>
                                            <div class="flex flex-col items-center">
                                                <span class="text-[9px] font-black {{ \Carbon\Carbon::parse($loan->due_date)->isPast() && $loan->status !== 'returned' ? 'text-rose-400' : 'text-slate-300' }} uppercase tracking-widest mb-0.5">Batas</span>
                                                <span class="text-xs font-black {{ \Carbon\Carbon::parse($loan->due_date)->isPast() && $loan->status !== 'returned' ? 'text-rose-600' : 'text-slate-700' }}">{{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M') }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-8 py-5 text-center">
                                        @if($loan->calculated_fine > 0)
                                            <div class="text-xs font-black text-rose-500 bg-rose-50 px-2.5 py-1 rounded-lg border border-rose-100 italic">Rp {{ number_format($loan->calculated_fine, 0, ',', '.') }}</div>
                                        @else
                                            <div class="text-xs font-bold text-slate-300 italic">Rp 0</div>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5 text-right">
                                        @if($loan->status === 'borrowed')
                                            <span class="inline-flex items-center px-3 py-1.5 text-[10px] font-black uppercase tracking-wider rounded-xl bg-amber-50 text-amber-600 border border-amber-100 shadow-sm shadow-amber-50/50">
                                                Dipinjam
                                            </span>
                                        @elseif($loan->status === 'pending_return')
                                            <span class="inline-flex items-center px-3 py-1.5 text-[10px] font-black uppercase tracking-wider rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 shadow-sm shadow-indigo-50/50">
                                                Verifikasi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1.5 text-[10px] font-black uppercase tracking-wider rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 shadow-sm shadow-emerald-50/50">
                                                Dikembalikan
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-8 py-20 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <div class="p-4 bg-slate-50 rounded-full text-slate-300">
                                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            </div>
                                            <p class="text-sm font-bold text-slate-400 italic">Belum ada aktivitas baru hari ini</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
        </div>
    </div>
</x-app-layout>
