<div id="login-modal" class="fixed inset-0 z-50 flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeLoginModal()"></div>
    
    <div class="relative bg-white rounded-3xl shadow-2xl overflow-hidden w-full max-w-lg mx-4 transform scale-95 transition-all duration-300" id="login-modal-content">
        <!-- Close Button -->
        <button onclick="closeLoginModal()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 z-50 p-2 rounded-full hover:bg-gray-100 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <!-- Step 1: Role Selection -->
        <div id="step-selection" class="p-8 md:p-10">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center p-3 bg-indigo-50 rounded-2xl mb-4">
                    <svg class="w-8 h-8 text-[var(--app-primary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-4.04-3.654A9.959 9.959 0 014.5 12c0-5.523 4.477-10 10-10s10 4.477 10 10a9.959 9.959 0 01-3.207 7.417m-5.071-4.654a4.5 4.5 0 11-4.5-4.5M15 11h.01"></path></svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900">Selamat Datang</h3>
                <p class="text-gray-500 text-sm">Masuk untuk mengakses perpustakaan digital kami.</p>
            </div>

            <div class="space-y-4">
                <!-- Option Siswa -->
                <button onclick="showLoginForm('siswa')" class="w-full group p-4 bg-white border-2 border-gray-100 rounded-2xl hover:border-indigo-500 hover:bg-indigo-50 transition-all flex items-center gap-4 text-left shadow-sm hover:shadow-md">
                    <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                    </div>
                    <div>
                        <div class="font-bold text-gray-900">Masuk sebagai Siswa</div>
                        <div class="text-xs text-gray-500">Akses katalog dan peminjaman buku.</div>
                    </div>
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-indigo-500 ml-auto transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>

                <!-- Option Admin -->
                <button onclick="showLoginForm('admin')" class="w-full group p-4 bg-white border-2 border-gray-100 rounded-2xl hover:border-gray-800 hover:bg-gray-50 transition-all flex items-center gap-4 text-left shadow-sm hover:shadow-md">
                    <div class="p-3 bg-gray-100 text-gray-600 rounded-xl group-hover:bg-gray-800 group-hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div>
                        <div class="font-bold text-gray-900">Masuk sebagai Admin</div>
                        <div class="text-xs text-gray-500">Kelola koleksi dan data peminjaman.</div>
                    </div>
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-gray-800 ml-auto transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>
        </div>

        <!-- Step 2: Login Form (Siswa) -->
        <div id="step-login-siswa" class="hidden p-8 md:p-10">
            <button onclick="backToSelection()" class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800 mb-6 transition-colors group">
                <svg class="w-4 h-4 mr-1 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </button>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Login Siswa</h3>
            <p class="text-gray-500 text-sm mb-6 leading-relaxed">Pinjam buku favorit Anda hari ini.</p>
            
            @if($errors->any() && old('role') === 'siswa')
                <div class="mb-6 p-4 rounded-xl bg-rose-50 text-rose-600 text-xs font-medium border border-rose-100 italic flex items-center gap-2 animate-shake">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="role" value="siswa">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1 px-1">Email Siswa</label>
                    <input type="email" name="email" value="{{ old('role') === 'siswa' ? old('email') : '' }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all placeholder-gray-400" placeholder="siswa@sekolah.com">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1 px-1">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all placeholder-gray-400" placeholder="••••••••">
                </div>
                <button type="submit" class="w-full bg-[var(--app-primary)] text-white font-bold py-3.5 px-4 rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-600/30 transform active:scale-95 mt-2">Masuk Sekarang</button>
            </form>
            <p class="text-sm text-center text-gray-500 mt-8">Belum punya akun? <a href="{{ route('register') }}" class="text-[var(--app-primary)] font-bold hover:underline">Daftar Akun Baru</a></p>
        </div>

        <!-- Step 2: Login Form (Admin) -->
        <div id="step-login-admin" class="hidden p-8 md:p-10">
            <button onclick="backToSelection()" class="inline-flex items-center text-sm font-medium text-gray-600 hover:text-gray-900 mb-6 transition-colors group">
                <svg class="w-4 h-4 mr-1 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </button>
            <h3 class="text-2xl font-bold text-gray-900 mb-2">Login Admin</h3>
            <p class="text-gray-500 text-sm mb-6 leading-relaxed">Dashboard manajemen perpustakaan.</p>
            
            @if($errors->any() && old('role') === 'admin')
                <div class="mb-6 p-4 rounded-xl bg-gray-50 text-gray-600 text-xs font-medium border border-gray-200 italic flex items-center gap-2">
                    <svg class="w-4 h-4 flex-shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="role" value="admin">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1 px-1">Email Admin</label>
                    <input type="email" name="email" value="{{ old('role') === 'admin' ? old('email') : '' }}" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-gray-800 focus:border-gray-800 outline-none transition-all placeholder-gray-400" placeholder="admin@perpustakaan.com">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1 px-1">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-gray-800 focus:border-gray-800 outline-none transition-all placeholder-gray-400" placeholder="••••••••">
                </div>
                <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3.5 px-4 rounded-xl hover:bg-gray-800 transition-all shadow-xl transform active:scale-95 mt-2">Kelola Sistem</button>
            </form>
        </div>
    </div>
</div>

<style>
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-4px); }
        75% { transform: translateX(4px); }
    }
    .animate-shake { animation: shake 0.3s ease-in-out; }
</style>

<script>
    const modal = document.getElementById('login-modal');
    const content = document.getElementById('login-modal-content');
    const stepSelection = document.getElementById('step-selection');
    const stepLoginSiswa = document.getElementById('step-login-siswa');
    const stepLoginAdmin = document.getElementById('step-login-admin');

    function openLoginModal() {
        modal.classList.remove('opacity-0', 'pointer-events-none');
        content.classList.remove('scale-95');
        content.classList.add('scale-100');
        
        // Reset to selection if no errors
        @if(!$errors->any())
            backToSelection();
        @endif
    }

    function closeLoginModal() {
        modal.classList.add('opacity-0', 'pointer-events-none');
        content.classList.remove('scale-100');
        content.classList.add('scale-95');
    }

    function showLoginForm(role) {
        stepSelection.classList.add('hidden');
        if (role === 'siswa') {
            stepLoginSiswa.classList.remove('hidden');
            stepLoginAdmin.classList.add('hidden');
        } else {
            stepLoginAdmin.classList.remove('hidden');
            stepLoginSiswa.classList.add('hidden');
        }
    }

    function backToSelection() {
        stepSelection.classList.remove('hidden');
        stepLoginSiswa.classList.add('hidden');
        stepLoginAdmin.classList.add('hidden');
    }

    // Auto open & set correct form if errors exist
    @if($errors->any())
        document.addEventListener('DOMContentLoaded', () => {
            modal.classList.remove('opacity-0', 'pointer-events-none');
            content.classList.remove('scale-95');
            content.classList.add('scale-100');
            showLoginForm('{{ old('role') }}');
        });
    @endif
</script>
