<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl text-gray-800 font-bold tracking-tight">Kelola Peminjaman</h1>
                <p class="text-slate-500 text-sm mt-1">Pantau dan verifikasi data transaksi peminjaman buku.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-3xl p-4 flex items-center gap-3 font-semibold shadow-sm">
                <div class="bg-emerald-500 text-white p-1 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 text-rose-700 bg-rose-50 border border-rose-200 rounded-3xl p-4 flex items-center gap-3 font-semibold shadow-sm">
                <div class="bg-rose-500 text-white p-1 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                {{ session('error') }}
            </div>
        @endif

        {{-- Status Filters --}}
        <div class="mb-6 border-b border-slate-200">
            <ul class="flex flex-wrap -mb-px text-sm font-bold text-center">
                <li class="mr-2">
                    <a href="{{ route('admin.loans.pending', ['status' => 'all']) }}" class="inline-block p-4 border-b-2 rounded-t-lg transition-colors {{ $status === 'all' ? 'text-indigo-600 border-indigo-600' : 'border-transparent text-slate-400 hover:text-slate-600 hover:border-slate-300' }}">Semua</a>
                </li>
                <li class="mr-2">
                    <a href="{{ route('admin.loans.pending', ['status' => 'borrowed']) }}" class="inline-block p-4 border-b-2 rounded-t-lg transition-colors {{ $status === 'borrowed' ? 'text-indigo-600 border-indigo-600' : 'border-transparent text-slate-400 hover:text-slate-600 hover:border-slate-300' }}">Dipinjam</a>
                </li>
                <li class="mr-2">
                    <a href="{{ route('admin.loans.pending', ['status' => 'pending_return']) }}" class="inline-block p-4 border-b-2 rounded-t-lg transition-colors {{ $status === 'pending_return' ? 'text-indigo-600 border-indigo-600' : 'border-transparent text-slate-400 hover:text-slate-600 hover:border-slate-300' }}">Menunggu Verifikasi</a>
                </li>
                <li class="mr-2">
                    <a href="{{ route('admin.loans.pending', ['status' => 'returned']) }}" class="inline-block p-4 border-b-2 rounded-t-lg transition-colors {{ $status === 'returned' ? 'text-indigo-600 border-indigo-600' : 'border-transparent text-slate-400 hover:text-slate-600 hover:border-slate-300' }}">Selesai</a>
                </li>
            </ul>
        </div>

        <div class="bg-white shadow-sm rounded-[2rem] border border-slate-200 overflow-hidden">
            <div class="p-3">
                <div class="overflow-x-auto">
                    <table class="table-auto w-full">
                        <thead class="text-xs font-bold uppercase text-slate-400 bg-slate-50/50 border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-5 whitespace-nowrap">
                                    <div class="text-left">Siswa</div>
                                </th>
                                <th class="px-6 py-5 whitespace-nowrap">
                                    <div class="text-left">Buku</div>
                                </th>
                                <th class="px-6 py-5 whitespace-nowrap">
                                    <div class="text-left">Status / Tanggal</div>
                                </th>
                                <th class="px-6 py-5 whitespace-nowrap">
                                    <div class="text-center">Denda</div>
                                </th>
                                <th class="px-6 py-5 whitespace-nowrap">
                                    <div class="text-center">Aksi</div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-slate-100">
                            @foreach($loans as $loan)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center text-white font-bold text-sm">
                                            {{ substr($loan->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-slate-900">{{ $loan->user->name }}</div>
                                            <div class="text-[10px] text-slate-400 uppercase tracking-wider font-bold">{{ $loan->user->nisn ?? 'No NISN' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-14 shrink-0 mr-4 rounded-xl overflow-hidden shadow-sm">
                                            @if($loan->book->cover)
                                                <img class="w-full h-full object-cover" src="{{ $loan->book->cover }}" alt="{{ $loan->book->title }}" />
                                            @else
                                                <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-400 text-[10px] border">Buku</div>
                                            @endif
                                        </div>
                                        <div class="max-w-[200px] truncate">
                                            <div class="font-bold text-slate-800">{{ $loan->book->title }}</div>
                                            <div class="text-xs text-slate-500 font-medium">{{ $loan->book->author }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    @if($loan->status === 'pending_return')
                                        <div class="inline-flex items-center px-3 py-1 rounded-full bg-amber-50 text-amber-600 border border-amber-100 text-[10px] font-bold uppercase tracking-wider mb-1">
                                            Menunggu Verifikasi
                                        </div>
                                    @elseif($loan->status === 'returned')
                                        <div class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-100 text-[10px] font-bold uppercase tracking-wider mb-1">
                                            Sudah Kembali
                                        </div>
                                    @else
                                        <div class="inline-flex items-center px-3 py-1 rounded-full bg-blue-50 text-blue-600 border border-blue-100 text-[10px] font-bold uppercase tracking-wider mb-1">
                                            Sedang Dipinjam
                                        </div>
                                    @endif
                                    <div class="text-slate-400 text-[11px] font-medium italic">
                                        {{ \Carbon\Carbon::parse($loan->borrow_date)->format('d M Y') }}
                                        @if($loan->returned_date)
                                            → {{ \Carbon\Carbon::parse($loan->returned_date)->format('d M Y') }}
                                        @else
                                            (Tempo: {{ \Carbon\Carbon::parse($loan->due_date)->format('d M Y') }})
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap text-center">
                                    @if($loan->calculated_fine > 0)
                                        <div class="inline-flex px-3 py-1 bg-rose-50 text-rose-600 font-bold text-xs rounded-xl border border-rose-100">
                                            Rp {{ number_format($loan->calculated_fine, 0, ',', '.') }}
                                        </div>
                                    @else
                                        <span class="text-slate-300 italic text-xs">Rp 0</span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 whitespace-nowrap">
                                    <div class="flex justify-center items-center space-x-3">
                                        @if($loan->status === 'pending_return')
                                            <form action="{{ route('admin.loans.approve', $loan) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2.5 rounded-2xl text-xs font-bold transition shadow-sm hover:shadow-md">
                                                    Terima
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.loans.reject', $loan) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-6 py-2.5 rounded-2xl text-xs font-bold transition">
                                                    Tolak
                                                </button>
                                            </form>
                                        @elseif($loan->status === 'returned')
                                            <form action="{{ route('admin.loans.revert', $loan) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-600 px-4 py-2.5 rounded-2xl text-xs font-bold transition border border-rose-100">
                                                    Batalkan Pengembalian
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.loans.return', $loan) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white px-6 py-2.5 rounded-2xl text-xs font-bold transition shadow-sm hover:shadow-md">
                                                    Selesaikan Pinjaman
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                            @if($loans->isEmpty())
                                <tr>
                                    <td colspan="5" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center max-w-xs mx-auto">
                                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4 border border-slate-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 text-slate-300">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.125 2.25h3.75a.75.75 0 01.75.75v1.125c0 .414.336.75.75.75h4.5a2.25 2.25 0 012.25 2.25v13.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V7.125a2.25 2.25 0 012.25-2.25h4.5c.414 0 .75-.336.75-.75V3a.75.75 0 01.75-.75z" />
                                                </svg>
                                            </div>
                                            <h3 class="text-slate-900 font-bold mb-1">Data Kosong</h3>
                                            <p class="text-slate-400 text-xs font-medium leading-relaxed">Tidak ada data peminjaman buku untuk kriteria ini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-8">
            {{ $loans->links() }}
        </div>
    </div>
</x-app-layout>
