<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-10 w-full max-w-3xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-700 flex items-center gap-1 mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
                Kembali ke Dashboard
            </a>
            <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Buat Peminjaman Baru</h1>
            <p class="text-slate-500 mt-1 font-medium italic">Catat peminjaman buku untuk siswa secara manual.</p>
        </div>

        @if(session('error'))
            <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-600 rounded-2xl flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="text-sm font-bold">{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <form action="{{ route('admin.loans.store') }}" method="POST" class="p-8 space-y-6">
                @csrf

                <!-- Siswa Selection -->
                <div class="space-y-2">
                    <label for="user_id" class="text-sm font-black text-slate-400 uppercase tracking-widest">Pilih Siswa</label>
                    <div class="relative group">
                        <select name="user_id" id="user_id" required class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 transition-all font-bold text-slate-700 appearance-none">
                            <option value="" disabled {{ !$selectedBookId ? 'selected' : '' }}>Pilih nama siswa...</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->nisn ?? 'No NISN' }})</option>
                            @endforeach
                        </select>
                        <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400 group-hover:text-indigo-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7 7"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Buku Selection -->
                <div class="space-y-2">
                    <label for="book_id" class="text-sm font-black text-slate-400 uppercase tracking-widest">Pilih Buku</label>
                    <div class="relative group">
                        <select name="book_id" id="book_id" required class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 transition-all font-bold text-slate-700 appearance-none">
                            <option value="" disabled {{ !$selectedBookId ? 'selected' : '' }}>Pilih judul buku...</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}" {{ $selectedBookId == $book->id ? 'selected' : '' }}>{{ $book->title }} (Stok: {{ $book->stock }})</option>
                            @endforeach
                        </select>
                        <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400 group-hover:text-indigo-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7 7"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Dates Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="borrow_date" class="text-sm font-black text-slate-400 uppercase tracking-widest">Tanggal Pinjam</label>
                        <input type="date" name="borrow_date" id="borrow_date" required value="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 transition-all font-bold text-slate-700">
                    </div>
                    <div class="space-y-2">
                        <label for="due_date" class="text-sm font-black text-slate-400 uppercase tracking-widest">Tanggal Kembali</label>
                        <input type="date" name="due_date" id="due_date" required value="{{ date('Y-m-d', strtotime('+10 days')) }}" class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 transition-all font-bold text-slate-700">
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black uppercase tracking-widest py-5 rounded-2xl shadow-lg shadow-indigo-100 transition-all transform active:scale-[0.98] flex items-center justify-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                        Simpan Peminjaman
                    </button>
                    <p class="text-center text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-4 italic">* Buku akan langsung berstatus DI PINJAM dan stok akan berkurang otomatis</p>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const borrowInput = document.getElementById('borrow_date');
            const dueInput = document.getElementById('due_date');

            function updateDueDate() {
                const borrowDate = new Date(borrowInput.value);
                if (!isNaN(borrowDate.getTime())) {
                    borrowDate.setDate(borrowDate.getDate() + 10);
                    
                    // Format for input[type="date"] is always YYYY-MM-DD
                    const year = borrowDate.getFullYear();
                    const month = String(borrowDate.getMonth() + 1).padStart(2, '0');
                    const day = String(borrowDate.getDate()).padStart(2, '0');
                    
                    dueInput.value = `${year}-${month}-${day}`;
                }
            }

            borrowInput.addEventListener('change', updateDueDate);
        });
    </script>
</x-app-layout>
