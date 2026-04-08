<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl text-gray-800 font-bold">Dashboard Admin</h1>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <div class="flex flex-col col-span-full sm:col-span-6 xl:col-span-4 bg-white shadow-lg rounded-sm border border-slate-200">
                <div class="px-5 pt-5 pb-5">
                    <h2 class="text-lg font-semibold text-slate-800 mb-2">Total Buku</h2>
                    <div class="text-3xl font-bold text-slate-800">{{ $totalBooks }}</div>
                </div>
                <div class="p-5 mt-auto border-t border-slate-100 flex justify-between items-center">
                    <a href="{{ route('admin.books.index') }}" class="text-sm font-medium text-indigo-500 hover:text-indigo-600">Kelola Buku -&gt;</a>
                </div>
            </div>

            <div class="flex flex-col col-span-full sm:col-span-6 xl:col-span-4 bg-white shadow-lg rounded-sm border border-slate-200">
                <div class="px-5 pt-5 pb-5 flex justify-between items-start">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-800 mb-2">Total Siswa</h2>
                        <div class="text-3xl font-bold text-slate-800">{{ $totalStudents }}</div>
                    </div>
                </div>
                <div class="p-5 mt-auto border-t border-slate-100 flex justify-between items-center">
                    <a href="{{ route('admin.students.index') }}" class="text-sm font-medium text-indigo-500 hover:text-indigo-600">Kelola Siswa -&gt;</a>
                </div>
            </div>

            <div class="flex flex-col col-span-full sm:col-span-6 xl:col-span-4 bg-white shadow-lg rounded-sm border border-slate-200">
                <div class="px-5 pt-5 pb-5 flex justify-between items-start">
                    <div>
                        <h2 class="text-lg font-semibold text-emerald-800 mb-2">Permintaan Kembali</h2>
                        <div class="text-3xl font-bold text-emerald-800">{{ $pendingReturnsCount }}</div>
                    </div>
                    @if($pendingReturnsCount > 0)
                        <div class="bg-rose-100 text-rose-600 text-xs font-bold px-2 py-1 rounded-full animate-pulse">
                            Butuh Verifikasi
                        </div>
                    @endif
                </div>
                <div class="p-5 mt-auto border-t border-slate-100 flex justify-between items-center">
                    <a href="{{ route('admin.loans.pending') }}" class="text-sm font-medium text-emerald-600 hover:text-emerald-700 font-bold italic">Verifikasi Pengembalian -&gt;</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
