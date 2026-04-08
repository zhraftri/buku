<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-12 space-y-10">
        <div class="flex items-center justify-between">
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Konfirmasi Peminjaman</h1>
            <a href="{{ route('book.show', $book->slug) }}" class="text-xs font-bold text-slate-400 hover:text-[var(--app-primary)] uppercase tracking-widest transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Batal
            </a>
        </div>

        <div class="grid lg:grid-cols-[1fr_0.8fr] gap-8 items-start">
            <div class="space-y-6">
                <!-- Book Summary Card -->
                <div class="bg-white rounded-[32px] border border-slate-100 p-8 shadow-sm flex gap-8 items-center">
                    <div class="w-32 h-44 flex-shrink-0 rounded-2xl overflow-hidden shadow-lg border border-slate-100 bg-slate-50">
                        @if($book->cover)
                            <img src="{{ $book->cover }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center p-4 bg-slate-800 text-white text-[10px] font-bold text-center leading-tight">{{ $book->title }}</div>
                        @endif
                    </div>
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-[0.2em] text-[var(--app-primary)] mb-2 block">{{ $book->category?->name ?? 'Umum' }}</span>
                        <h2 class="text-2xl font-black text-slate-900 leading-tight mb-2">{{ $book->title }}</h2>
                        <p class="text-sm font-bold text-slate-500 mb-4">Oleh {{ $book->author }}</p>
                        <div class="flex gap-2">
                             <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-100">STOK: {{ $book->stock }}</span>
                        </div>
                    </div>
                </div>

                <!-- Guidance/Rules Card -->
                <div class="bg-indigo-50/50 rounded-[32px] border border-indigo-100/50 p-8 space-y-4">
                    <h4 class="text-indigo-900 font-black text-xs uppercase tracking-widest flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Informasi Penting
                    </h4>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-3 text-sm font-semibold text-indigo-800/80">
                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 mt-1.5 flex-shrink-0"></span>
                            Durasi peminjaman maksimal adalah 10 hari sejak tanggal pinjam.
                        </li>
                        <li class="flex items-start gap-3 text-sm font-semibold text-indigo-800/80">
                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 mt-1.5 flex-shrink-0"></span>
                            Keterlambatan akan dikenakan denda sebesar Rp 1.000 per hari.
                        </li>
                        <li class="flex items-start gap-3 text-sm font-semibold text-indigo-800/80">
                            <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 mt-1.5 flex-shrink-0"></span>
                            Pastikan fisik buku dalam keadaan baik saat meminjam & mengembalikan.
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Form Sidebar -->
            <div class="bg-white rounded-[32px] border border-slate-100 p-8 shadow-xl shadow-slate-200/50">
                <form action="{{ route('student.loans.store', $book) }}" method="POST" class="space-y-6">
                    @csrf

                    @if(session('error'))
                        <div class="p-4 bg-rose-50 border border-rose-100 text-rose-700 text-xs font-bold rounded-2xl flex items-center gap-3">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="space-y-5">
                        <!-- User Details (Static) -->
                        <div class="space-y-4">
                            <div class="space-y-1">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Nama Siswa</label>
                                <div class="px-4 py-3 bg-slate-50 rounded-2xl text-sm font-bold text-slate-700 border border-slate-100">{{ auth()->user()->name }}</div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Kelas</label>
                                <div class="px-4 py-3 bg-slate-50 rounded-2xl text-sm font-bold text-slate-700 border border-slate-100">{{ auth()->user()->kelas ?? '-' }}</div>
                            </div>
                        </div>

                        <hr class="border-slate-100">

                        <!-- Dates -->
                        <div class="space-y-4">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1" for="borrow_date">Tanggal Pinjam</label>
                                <div class="relative group">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-slate-300 group-focus-within:text-[var(--app-primary)] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <input type="date" name="borrow_date" id="borrow_date" value="{{ old('borrow_date', now()->toDateString()) }}" min="{{ now()->toDateString() }}"
                                           class="w-full pl-12 pr-4 py-4 bg-slate-50 border-none rounded-2xl text-slate-700 font-bold focus:ring-4 focus:ring-indigo-100 transition-all cursor-pointer" required>
                                </div>
                                @error('borrow_date')<p class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</p>@enderror
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Estimasi Tanggal Kembali</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div id="return_date_display" class="w-full pl-12 pr-4 py-4 bg-indigo-50/50 rounded-2xl text-indigo-700 font-black border border-indigo-100 tracking-tight">
                                        Calculating...
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 space-y-4">
                        <button type="submit" class="w-full bg-[var(--app-primary)] hover:bg-indigo-700 text-white font-black py-4 rounded-2xl transition-all shadow-xl shadow-indigo-100 active:scale-95 uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                            Konfirmasi Pinjam
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </button>
                        <p class="text-center text-[10px] text-slate-400 font-bold uppercase tracking-widest leading-relaxed">
                            Dengan meminjam, Anda bertanggung jawab penuh atas kondisi fisik buku.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const borrowInput = document.getElementById('borrow_date');
            const returnDisplay = document.getElementById('return_date_display');

            function updateReturnDate() {
                const borrowDate = new Date(borrowInput.value);
                if (!isNaN(borrowDate.getTime())) {
                    borrowDate.setDate(borrowDate.getDate() + 10);

                    const options = { year: 'numeric', month: 'long', day: 'numeric' };
                    returnDisplay.innerText = borrowDate.toLocaleDateString('id-ID', options);
                }
            }

            borrowInput.addEventListener('change', updateReturnDate);
            updateReturnDate(); // Initial call
        });
    </script>
        </div>
    </div>
</x-app-layout>
