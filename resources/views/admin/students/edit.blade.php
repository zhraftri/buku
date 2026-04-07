<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl text-gray-800 font-bold">Edit Siswa</h1>
            </div>
            <div>
                <a href="{{ route('admin.students.index') }}" class="text-sm font-medium text-indigo-500 hover:text-indigo-600">&lt;- Kembali</a>
            </div>
        </div>

        <div class="bg-white shadow-lg rounded-sm border border-slate-200">
            <div class="px-5 py-4">
                <form action="{{ route('admin.students.update', $student) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium mb-1" for="name">Nama Lengkap <span class="text-rose-500">*</span></label>
                                <input id="name" class="form-input w-full px-3 py-2 border rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('name') border-rose-500 @else border-slate-300 @enderror" type="text" name="name" value="{{ old('name', $student->name) }}" required />
                                @error('name')<div class="text-xs mt-1 text-rose-500">{{ $message }}</div>@enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium mb-1" for="email">Email <span class="text-rose-500">*</span></label>
                                <input id="email" class="form-input w-full px-3 py-2 border rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('email') border-rose-500 @else border-slate-300 @enderror" type="email" name="email" value="{{ old('email', $student->email) }}" required />
                                @error('email')<div class="text-xs mt-1 text-rose-500">{{ $message }}</div>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1" for="password">Password Baru (Opsional)</label>
                                <input id="password" class="form-input w-full px-3 py-2 border rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('password') border-rose-500 @else border-slate-300 @enderror" type="password" name="password" placeholder="Biarkan kosong jika tidak diubah" />
                                @error('password')<div class="text-xs mt-1 text-rose-500">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="space-y-4 md:border-l md:pl-4 border-slate-200">
                            <div>
                                <label class="block text-sm font-medium mb-1" for="nisn">NISN</label>
                                <input id="nisn" class="form-input w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" type="text" name="nisn" value="{{ old('nisn', $student->nisn) }}" />
                                @error('nisn')<div class="text-xs mt-1 text-rose-500">{{ $message }}</div>@enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1" for="kelas">Kelas</label>
                                <select id="kelas" name="kelas" class="form-select w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                    <option value="">Pilih Kelas</option>
                                    <option value="X" {{ old('kelas', $student->kelas) == 'X' ? 'selected' : '' }}>X</option>
                                    <option value="XI" {{ old('kelas', $student->kelas) == 'XI' ? 'selected' : '' }}>XI</option>
                                    <option value="XII" {{ old('kelas', $student->kelas) == 'XII' ? 'selected' : '' }}>XII</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-1" for="jurusan">Jurusan</label>
                                <input id="jurusan" class="form-input w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" type="text" name="jurusan" value="{{ old('jurusan', $student->jurusan) }}" placeholder="Contoh: RPL, TKJ" />
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 border-t border-slate-200 pt-4">
                        <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white font-medium py-2 px-6 rounded shadow">Perbarui Siswa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
