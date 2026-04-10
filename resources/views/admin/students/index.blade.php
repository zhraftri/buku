<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-10 w-full max-w-7xl mx-auto space-y-8">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Kelola Siswa</h1>
                <p class="text-slate-500 mt-1 font-medium italic">Manajemen data seluruh siswa yang terdaftar dalam sistem.</p>
            </div>
            <a href="{{ route('admin.students.create') }}" class="group inline-flex items-center gap-2.5 px-6 py-3.5 bg-indigo-600 text-white font-black text-sm rounded-2xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all duration-300">
                <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                Tambah Siswa Baru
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
            <form action="{{ route('admin.students.index') }}" method="GET" class="flex flex-col md:flex-row items-end gap-6">
                <!-- Search Input Group -->
                <div class="flex-1 w-full space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Cari Siswa</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-indigo-500">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="block w-full pl-11 pr-4 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl focus:ring-0 text-sm font-bold text-slate-700 placeholder-slate-400 transition-all shadow-inner"
                               placeholder="Cari berdasarkan nama, email, NISN, atau jurusan...">
                    </div>
                </div>

                <!-- Kelas Filter Group -->
                <div class="w-full md:w-36 space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Kelas</label>
                    <div class="relative">
                        <select name="kelas" onchange="this.form.submit()"
                                class="appearance-none block w-full px-5 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl focus:ring-0 text-sm font-bold text-slate-700 transition-all shadow-inner cursor-pointer">
                            <option value="">Semua</option>
                            <option value="X" {{ request('kelas') === 'X' ? 'selected' : '' }}>X</option>
                            <option value="XI" {{ request('kelas') === 'XI' ? 'selected' : '' }}>XI</option>
                            <option value="XII" {{ request('kelas') === 'XII' ? 'selected' : '' }}>XII</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Jurusan Filter Group -->
                <div class="w-full md:w-64 space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1">Jurusan</label>
                    <div class="relative">
                        <select name="jurusan" onchange="this.form.submit()"
                                class="appearance-none block w-full px-5 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl focus:ring-0 text-sm font-bold text-slate-700 transition-all shadow-inner cursor-pointer">
                            <option value="">Semua Jurusan</option>
                            <option value="Rekayasa Perangkat Lunak" {{ request('jurusan') === 'Rekayasa Perangkat Lunak' ? 'selected' : '' }}>Rekayasa Perangkat Lunak</option>
                            <option value="Teknik Komputer Jaringan" {{ request('jurusan') === 'Teknik Komputer Jaringan' ? 'selected' : '' }}>Teknik Komputer Jaringan</option>
                            <option value="Bisnis Daring dan Pemasaran" {{ request('jurusan') === 'Bisnis Daring dan Pemasaran' ? 'selected' : '' }}>Bisnis Daring dan Pemasaran</option>
                            <option value="Otomatisasi dan Tata Kelola Perkantoran" {{ request('jurusan') === 'Otomatisasi dan Tata Kelola Perkantoran' ? 'selected' : '' }}>Otomatisasi dan Tata Kelola Perkantoran</option>
                            <option value="Akuntansi dan Keuangan Lembaga" {{ request('jurusan') === 'Akuntansi dan Keuangan Lembaga' ? 'selected' : '' }}>Akuntansi dan Keuangan Lembaga</option>
                            <option value="Tata Busana" {{ request('jurusan') === 'Tata Busana' ? 'selected' : '' }}>Tata Busana</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Reset Button -->
                @if(request()->anyFilled(['search', 'kelas', 'jurusan']))
                <div class="pb-0.5">
                    <a href="{{ route('admin.students.index') }}" class="inline-flex items-center justify-center p-4 bg-rose-50 text-rose-500 hover:bg-rose-600 hover:text-white rounded-2xl transition-all duration-300 shadow-sm border border-rose-100" title="Reset Semua Filter">
                        <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </a>
                </div>
                @endif
            </form>
        </div>

        <!-- Students Table Card -->
        <div class="bg-white rounded-4xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th class="px-8 py-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Biodata Siswa</th>
                            <th class="px-8 py-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Kontak</th>
                            <th class="px-8 py-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Kelas & Jurusan</th>
                            <th class="px-8 py-6 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 text-right">Manajemen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($students as $student)
                        <tr class="hover:bg-slate-50/40 transition-all duration-200 group">
                            <td class="px-8 py-7">
                                <div class="flex items-center gap-6">
                                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center overflow-hidden border-2 border-white shadow-sm transition-all duration-300 group-hover:shadow-indigo-100 group-hover:scale-105">
                                        @if($student->avatar)
                                            <img src="{{ asset($student->avatar) }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-base font-black">{{ substr($student->name, 0, 1) }}</span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="text-base font-black text-slate-800 group-hover:text-indigo-600 transition-colors leading-tight mb-1">{{ $student->name }}</div>
                                        <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-2">
                                            <span>NISN: {{ $student->nisn ?? '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-7">
                                <div class="inline-flex items-center gap-2.5 px-3 py-2 bg-slate-50 border border-slate-100 rounded-xl group-hover:bg-white group-hover:border-indigo-100 transition-all duration-300">
                                    <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    <span class="text-xs font-bold text-slate-600 lowercase tracking-wide group-hover:text-slate-800 transition-colors">{{ $student->email }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-7 text-center">
                                <div class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-full shadow-sm shadow-emerald-50/50">
                                    <span class="text-[10px] font-black uppercase tracking-[0.2em]">{{ $student->kelas ?? '-' }}</span>
                                    <span class="text-[10px] font-black uppercase tracking-[0.2em]">{{ $student->jurusan ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-7 text-right">
                                <div class="flex justify-end items-center gap-3">
                                    <a href="{{ route('admin.students.edit', $student) }}" class="p-3.5 text-indigo-500 hover:bg-indigo-50 hover:text-indigo-600 rounded-2xl transition-all duration-300" title="Edit Data Siswa">
                                        <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    <form action="{{ route('admin.students.destroy', $student) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?');" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-3.5 text-rose-500 hover:bg-rose-50 hover:text-rose-600 rounded-2xl transition-all duration-300" title="Hapus Data Siswa">
                                            <svg class="w-5.5 h-5.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-24 text-center">
                                <div class="flex flex-col items-center gap-4">
                                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center text-slate-200">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-base font-black text-slate-800">Tidak ada siswa ditemukan</p>
                                        <p class="text-sm font-medium text-slate-400 italic text-center">Belum ada data siswa atau hasil pencarian nihil.</p>
                                    </div>
                                    @if(request('search'))
                                        <a href="{{ route('admin.students.index') }}" class="mt-2 px-6 py-2.5 bg-indigo-50 text-indigo-600 font-extrabold text-xs uppercase tracking-widest rounded-xl hover:bg-indigo-600 hover:text-white transition-all duration-300">Lihat Semua Siswa</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination Section -->
        @if($students->hasPages())
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-4">
            {{ $students->appends(request()->all())->links() }}
        </div>
        @endif
    </div>
</x-app-layout>
