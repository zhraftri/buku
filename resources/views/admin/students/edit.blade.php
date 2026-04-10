<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-10 w-full max-w-4xl mx-auto space-y-8">
        
        <!-- Header / Back Button -->
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.students.index') }}" class="group inline-flex items-center gap-2 text-slate-400 hover:text-indigo-600 transition-colors">
                <div class="p-2 bg-white rounded-xl border border-slate-100 group-hover:border-indigo-100 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </div>
                <span class="text-sm font-black uppercase tracking-widest">Kembali ke Daftar</span>
            </a>
        </div>

        <div class="bg-white rounded-4xl border border-slate-100 shadow-sm overflow-hidden">
            <!-- Form Header -->
            <div class="p-8 border-b border-slate-50 bg-linear-to-r from-slate-50/50 to-white flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-black text-slate-800 tracking-tight">Edit Data Siswa</h2>
                    <p class="text-xs font-bold text-slate-400 mt-1 uppercase tracking-wider">Perbarui informasi biodata dan akun siswa</p>
                </div>
                <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 overflow-hidden border-2 border-white shadow-sm">
                    @if($student->avatar)
                        <img src="{{ asset($student->avatar) }}" class="w-full h-full object-cover">
                    @else
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    @endif
                </div>
            </div>

            <form action="{{ route('admin.students.update', $student) }}" method="POST" class="p-10">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <!-- Left Column: Identitas Akun -->
                    <div class="space-y-6">
                        <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-indigo-500 border-b border-indigo-50 pb-2">Identitas Utama</h3>
                        
                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1" for="name">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <input type="text" name="name" id="name" value="{{ old('name', $student->name) }}" required
                                    class="block w-full pl-11 pr-4 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl focus:ring-0 text-sm font-bold text-slate-700 placeholder-slate-400 transition-all shadow-inner"
                                    placeholder="Nama lengkap siswa...">
                            </div>
                            @error('name')<p class="text-[10px] font-bold text-rose-500 ml-1 mt-1 italic">{{ $message }}</p>@enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1" for="email">Alamat Email <span class="text-rose-500">*</span></label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <input type="email" name="email" id="email" value="{{ old('email', $student->email) }}" required
                                    class="block w-full pl-11 pr-4 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl focus:ring-0 text-sm font-bold text-slate-700 placeholder-slate-400 transition-all shadow-inner"
                                    placeholder="email@sekolah.sch.id">
                            </div>
                            @error('email')<p class="text-[10px] font-bold text-rose-500 ml-1 mt-1 italic">{{ $message }}</p>@enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1" for="password">Password Baru (Opsional)</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </div>
                                <input type="password" name="password" id="password"
                                    class="block w-full pl-11 pr-4 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl focus:ring-0 text-sm font-bold text-slate-700 placeholder-slate-400 transition-all shadow-inner"
                                    placeholder="Biarkan kosong jika tidak diubah...">
                            </div>
                            @error('password')<p class="text-[10px] font-bold text-rose-500 ml-1 mt-1 italic">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <!-- Right Column: Informasi Sekolah -->
                    <div class="space-y-6">
                        <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500 border-b border-emerald-50 pb-2">Data Akademik</h3>

                        <div class="space-y-2">
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1" for="nisn">Nomor Induk (NISN)</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 7h10M7 12h10M7 17h6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"></path></svg>
                                </div>
                                <input type="text" name="nisn" id="nisn" value="{{ old('nisn', $student->nisn) }}"
                                    class="block w-full pl-11 pr-4 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl focus:ring-0 text-sm font-bold text-slate-700 placeholder-slate-400 transition-all shadow-inner"
                                    placeholder="Masukkan NISN...">
                            </div>
                            @error('nisn')<p class="text-[10px] font-bold text-rose-500 ml-1 mt-1 italic">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1" for="kelas">Kelas</label>
                                <div class="relative">
                                    <select name="kelas" id="kelas"
                                            class="appearance-none block w-full px-5 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl focus:ring-0 text-sm font-bold text-slate-700 transition-all shadow-inner cursor-pointer">
                                        <option value="">Pilih Kelas</option>
                                        <option value="X" {{ old('kelas', $student->kelas) == 'X' ? 'selected' : '' }}>X</option>
                                        <option value="XI" {{ old('kelas', $student->kelas) == 'XI' ? 'selected' : '' }}>XI</option>
                                        <option value="XII" {{ old('kelas', $student->kelas) == 'XII' ? 'selected' : '' }}>XII</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1" for="jurusan">Jurusan</label>
                                <div class="relative">
                                    <select name="jurusan" id="jurusan"
                                            class="appearance-none block w-full px-5 py-4 bg-slate-50 border-2 border-transparent focus:border-indigo-500 focus:bg-white rounded-2xl focus:ring-0 text-sm font-bold text-slate-700 transition-all shadow-inner cursor-pointer text-ellipsis overflow-hidden">
                                        <option value="">Pilih Jurusan</option>
                                        <option value="Rekayasa Perangkat Lunak" {{ old('jurusan', $student->jurusan) == 'Rekayasa Perangkat Lunak' ? 'selected' : '' }}>Rekayasa Perangkat Lunak</option>
                                        <option value="Teknik Komputer Jaringan" {{ old('jurusan') == 'Teknik Komputer Jaringan' || $student->jurusan == 'Teknik Komputer Jaringan' ? 'selected' : '' }}>Teknik Komputer Jaringan</option>
                                        <option value="Bisnis Daring dan Pemasaran" {{ old('jurusan', $student->jurusan) == 'Bisnis Daring dan Pemasaran' ? 'selected' : '' }}>Bisnis Daring dan Pemasaran</option>
                                        <option value="Otomatisasi dan Tata Kelola Perkantoran" {{ old('jurusan', $student->jurusan) == 'Otomatisasi dan Tata Kelola Perkantoran' ? 'selected' : '' }}>Otomatisasi dan Tata Kelola Perkantoran</option>
                                        <option value="Akuntansi dan Keuangan Lembaga" {{ old('jurusan', $student->jurusan) == 'Akuntansi dan Keuangan Lembaga' ? 'selected' : '' }}>Akuntansi dan Keuangan Lembaga</option>
                                        <option value="Tata Busana" {{ old('jurusan', $student->jurusan) == 'Tata Busana' ? 'selected' : '' }}>Tata Busana</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-12 flex items-center justify-end gap-4 border-t border-slate-50 pt-8">
                    <a href="{{ route('admin.students.index') }}" class="px-8 py-4 bg-slate-50 text-slate-600 font-black text-xs uppercase tracking-widest rounded-2xl hover:bg-slate-100 transition-all duration-300">
                        Batal
                    </a>
                    <button type="submit" class="px-10 py-4 bg-indigo-600 text-white font-black text-xs uppercase tracking-widest rounded-2xl shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all duration-300 transform active:scale-95 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        Perbarui Data Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
