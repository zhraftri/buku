<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[var(--app-bg)] py-12 px-4 sm:px-6 lg:px-8 relative">
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-50 to-white z-0 pointer-events-none"></div>
        <div class="max-w-md w-full relative z-10 bg-white p-10 rounded-3xl shadow-xl border border-gray-100">
            <div class="text-center mb-8">
                <a href="{{ route('landing') }}" class="inline-flex items-center justify-center p-3 bg-indigo-50 rounded-2xl mb-4 text-[var(--app-primary)]">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </a>
                <h2 class="text-3xl font-extrabold text-gray-900">Daftar Akun Siswa</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Atau <a href="{{ route('landing') }}" class="font-medium text-[var(--app-primary)] hover:text-indigo-500">kembali ke halaman login</a>
                </p>
            </div>
            
            <form class="space-y-5" action="{{ route('register.post') }}" method="POST">
                @csrf
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-100 text-red-600 p-4 rounded-xl text-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input name="email" type="email" required class="appearance-none relative block w-full px-4 py-3 bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-900 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[var(--app-primary)] focus:border-transparent sm:text-sm transition-all" placeholder="siswa@sekolah.com">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NISN</label>
                    <input name="nisn" type="text" required class="appearance-none relative block w-full px-4 py-3 bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-900 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[var(--app-primary)] focus:border-transparent sm:text-sm transition-all" placeholder="Nomor Induk Siswa Nasional">
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                        <input name="jurusan" type="text" required class="appearance-none relative block w-full px-4 py-3 bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-900 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[var(--app-primary)] focus:border-transparent sm:text-sm transition-all" placeholder="RPL / TKJ">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                        <input name="kelas" type="text" required class="appearance-none relative block w-full px-4 py-3 bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-900 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[var(--app-primary)] focus:border-transparent sm:text-sm transition-all" placeholder="X / XI / XII">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input name="password" type="password" required class="appearance-none relative block w-full px-4 py-3 bg-gray-50 border border-gray-200 placeholder-gray-400 text-gray-900 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[var(--app-primary)] focus:border-transparent sm:text-sm transition-all" placeholder="Minimal 8 karakter">
                </div>

                <div class="pt-2">
                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-base font-bold rounded-xl text-white bg-[var(--app-primary)] hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[var(--app-primary)] shadow-lg shadow-indigo-600/30 transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                        Buat Akun Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
