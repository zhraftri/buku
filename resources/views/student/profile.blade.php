<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-10 w-full max-w-4xl mx-auto">
        <div class="mb-8 items-center flex justify-between">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">Profil Saya</h1>
                <p class="text-slate-500 mt-1 font-medium">Kelola informasi pribadi dan foto profil Anda.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-4 duration-300">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span class="font-bold text-sm">{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left Column: Avatar -->
            <div class="lg:col-span-1">
                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm text-center relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-b from-indigo-50/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    
                    <div class="relative z-10">
                        <div class="w-32 h-32 mx-auto mb-6 relative group/avatar">
                            @if($user->avatar)
                                <img id="current-avatar-display" src="{{ $user->avatar }}" class="w-full h-full rounded-3xl object-cover shadow-xl border-4 border-white ring-1 ring-slate-100 group-hover/avatar:scale-105 transition-transform duration-500">
                            @else
                                <div id="avatar-placeholder" class="w-full h-full rounded-3xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-4xl font-black text-white shadow-xl border-4 border-white ring-1 ring-slate-100 group-hover/avatar:scale-105 transition-transform duration-500 uppercase">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                            
                            <label for="avatar-input" class="absolute -bottom-2 -right-2 bg-white p-2.5 rounded-2xl shadow-lg border border-slate-100 text-indigo-600 hover:text-indigo-700 hover:scale-110 active:scale-95 transition-all cursor-pointer group/btn">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                <span class="absolute right-full mr-3 top-1/2 -translate-y-1/2 bg-slate-800 text-white text-[10px] font-bold px-2 py-1 rounded-lg opacity-0 group-hover/btn:opacity-100 transition-opacity whitespace-nowrap pointer-events-none uppercase tracking-widest">Ganti Foto</span>
                            </label>
                            <input type="file" id="avatar-input" class="hidden" accept="image/*">
                        </div>

                        <h3 class="font-extrabold text-slate-800 text-lg mb-1">{{ $user->name }}</h3>
                        <p class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-6">{{ $user->role }}</p>
                        
                        <div class="pt-6 border-t border-slate-50 space-y-3">
                            <div class="flex items-center justify-between text-left px-2">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">NISN</span>
                                <span class="text-sm font-bold text-slate-700">{{ $user->nisn ?? '-'}}</span>
                            </div>
                            <div class="flex items-center justify-between text-left px-2">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Kelas</span>
                                <span class="text-sm font-bold text-slate-700">{{ $user->kelas ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Form -->
            <div class="lg:col-span-2">
                <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm h-full">
                    <form action="{{ route('student.profile.update') }}" method="POST" id="profile-form">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="cropped_avatar" id="cropped_avatar">

                        <div class="space-y-8">
                            <div class="grid grid-cols-1 gap-6">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1" for="name">Nama Lengkap</label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-slate-300 group-focus-within:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                        </div>
                                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="w-full pl-12 pr-4 py-4 bg-slate-50 border-none rounded-2xl text-slate-700 font-bold focus:ring-4 focus:ring-indigo-100 transition-all placeholder:text-slate-300" placeholder="Masukkan nama lengkap">
                                    </div>
                                    @error('name')<p class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</p>@enderror
                                </div>

                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1" for="email">Alamat Email</label>
                                    <div class="relative group">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <svg class="w-5 h-5 text-slate-300 group-focus-within:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="w-full pl-12 pr-4 py-4 bg-slate-50 border-none rounded-2xl text-slate-700 font-bold focus:ring-4 focus:ring-indigo-100 transition-all placeholder:text-slate-300" placeholder="nama@email.com">
                                    </div>
                                    @error('email')<p class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</p>@enderror
                                </div>
                            </div>

                            <div class="pt-4">
                                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-black py-4 rounded-2xl transition-all shadow-xl shadow-indigo-100 active:scale-95 uppercase tracking-widest text-xs flex items-center justify-center gap-3">
                                    Simpan Perubahan
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2,5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </button>
                                <p class="text-center text-[10px] text-slate-400 mt-6 font-bold uppercase tracking-widest">Terakhir diperbarui: {{ $user->updated_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Crop Modal (Reusable) -->
    <div id="crop-modal" class="fixed inset-0 z-[9999] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/90 transition-opacity"></div>
        <div class="fixed inset-0 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-[2.5rem] bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-xl">
                    <div class="bg-indigo-50 px-8 py-6 flex justify-between items-center border-b border-indigo-100 relative z-50">
                        <h3 class="text-lg font-black text-indigo-900 uppercase tracking-widest">Potong Foto Profil</h3>
                        <div class="flex gap-3">
                            <button type="button" id="btn-cancel-crop" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 transition-all cursor-pointer">Batal</button>
                            <button type="button" id="btn-crop" class="px-6 py-2.5 rounded-xl bg-indigo-600 text-xs font-black text-white hover:bg-indigo-700 transition-all transform active:scale-95 shadow-lg shadow-indigo-100 uppercase tracking-widest cursor-pointer">Terapkan</button>
                        </div>
                    </div>

                    <div class="bg-white p-8">
                        <div class="w-full bg-slate-50 rounded-3xl overflow-hidden shadow-inner border border-slate-100" style="max-height: 60vh;">
                            <img id="image-to-crop" src="" class="max-w-full block">
                        </div>
                        <p class="mt-4 text-[10px] font-black text-slate-400 flex items-center gap-2 uppercase tracking-widest justify-center">
                            <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Sesuaikan area potong untuk foto terbaik.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let cropper;
            const cropModal = document.getElementById('crop-modal');
            const imageToCrop = document.getElementById('image-to-crop');
            const avatarInput = document.getElementById('avatar-input');
            const croppedAvatarInput = document.getElementById('cropped_avatar');
            const currentAvatarDisplay = document.getElementById('current-avatar-display');
            const avatarPlaceholder = document.getElementById('avatar-placeholder');

            avatarInput.addEventListener('change', function(e) {
                const files = e.target.files;
                if (files && files.length > 0) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        imageToCrop.src = event.target.result;
                        imageToCrop.onload = function() {
                            cropModal.classList.remove('hidden');
                            if (cropper) cropper.destroy();
                            cropper = new Cropper(imageToCrop, {
                                aspectRatio: 1, // Profile photos are usually square
                                viewMode: 1,
                                background: false,
                                responsive: true,
                                autoCropArea: 0.8,
                            });
                            imageToCrop.onload = null;
                        };
                    };
                    reader.readAsDataURL(files[0]);
                }
            });

            document.getElementById('btn-crop').addEventListener('click', function() {
                if (cropper) {
                    const canvas = cropper.getCroppedCanvas({
                        width: 400,
                        height: 400,
                        imageSmoothingEnabled: true,
                        imageSmoothingQuality: 'high',
                    });
                    
                    if (canvas) {
                        const base64data = canvas.toDataURL('image/jpeg', 0.9);
                        croppedAvatarInput.value = base64data;
                        
                        // Show preview immediately
                        if (currentAvatarDisplay) {
                            currentAvatarDisplay.src = base64data;
                        } else if (avatarPlaceholder) {
                            // Create temporary display element
                            const img = document.createElement('img');
                            img.src = base64data;
                            img.className = avatarPlaceholder.className + ' object-cover';
                            img.id = 'current-avatar-display';
                            avatarPlaceholder.replaceWith(img);
                        }
                        
                        cropModal.classList.add('hidden');
                    }
                }
            });

            document.getElementById('btn-cancel-crop').addEventListener('click', function() {
                cropModal.classList.add('hidden');
                avatarInput.value = '';
            });
        });
    </script>
</x-app-layout>
