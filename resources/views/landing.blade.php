<x-guest-layout>
    <div class="relative min-h-screen bg-[var(--app-bg)] text-[var(--app-text)] overflow-hidden">
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -top-40 -right-24 h-[520px] w-[520px] rounded-full bg-[var(--app-primary-10)] blur-3xl"></div>
            <div class="absolute top-[35%] -left-32 h-[420px] w-[420px] rounded-full bg-[var(--app-primary-50)] blur-[90px]"></div>
            <div class="absolute bottom-[-20%] right-[10%] h-[380px] w-[380px] rounded-full bg-[var(--app-surface-muted)] blur-[110px]"></div>
        </div>

        <header class="relative z-10">
            <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10 pt-8 pb-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="h-11 w-11 rounded-2xl bg-[var(--app-primary)] text-white flex items-center justify-center shadow-lg shadow-indigo-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <div class="leading-tight">
                        <div class="text-lg font-bold tracking-tight">E-Pustaka</div>
                        <div class="text-xs text-[var(--app-muted)]">Perpustakaan Digital</div>
                    </div>
                </div>
                <div class="hidden md:flex items-center gap-3">
                    <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold text-[var(--app-primary)] hover:text-indigo-700">Buat Akun</a>
                    <button onclick="openLoginModal()" class="px-5 py-2.5 text-sm font-bold rounded-xl text-white bg-[var(--app-primary)] hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">
                        Masuk
                    </button>
                </div>
            </div>
        </header>

        <main class="relative z-10">
            <section class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10 pt-8 pb-16 grid lg:grid-cols-[1.05fr_0.95fr] gap-12 items-center">
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 rounded-full border border-indigo-100 bg-white/70 px-4 py-2 text-xs font-semibold text-[var(--app-primary)] shadow-sm">
                        <span class="h-2 w-2 rounded-full bg-[var(--app-primary)]"></span>
                        Platform perpustakaan modern untuk sekolah
                    </div>
                    <div class="space-y-5">
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight font-[var(--app-font-display)]">
                            Pengalaman membaca yang terasa premium, cepat, dan rapi.
                        </h1>
                        <p class="text-lg text-[var(--app-muted)] leading-relaxed max-w-xl">
                            Kelola koleksi, rekomendasi, dan peminjaman buku secara digital. Semua tersusun rapi sehingga siswa
                            fokus pada eksplorasi buku, bukan cari-cari file.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button onclick="openLoginModal()" class="inline-flex justify-center items-center px-7 py-4 text-base font-bold rounded-2xl text-white bg-[var(--app-primary)] hover:bg-indigo-700 shadow-xl shadow-indigo-200 transition-all">
                            Mulai Membaca
                        </button>
                        <a href="{{ route('register') }}" class="inline-flex justify-center items-center px-7 py-4 text-base font-bold rounded-2xl text-[var(--app-text)] bg-white border border-slate-200 hover:border-indigo-200 hover:text-[var(--app-primary)] transition-all">
                            Daftar Akun Siswa
                        </a>
                    </div>
                    <div class="grid grid-cols-3 gap-4 max-w-md">
                        <div class="rounded-2xl bg-white/80 border border-slate-100 px-4 py-3 shadow-sm">
                            <div class="text-2xl font-extrabold text-[var(--app-text)]">2K+</div>
                            <div class="text-xs text-[var(--app-muted)]">Koleksi digital</div>
                        </div>
                        <div class="rounded-2xl bg-white/80 border border-slate-100 px-4 py-3 shadow-sm">
                            <div class="text-2xl font-extrabold text-[var(--app-text)]">98%</div>
                            <div class="text-xs text-[var(--app-muted)]">Siswa aktif</div>
                        </div>
                        <div class="rounded-2xl bg-white/80 border border-slate-100 px-4 py-3 shadow-sm">
                            <div class="text-2xl font-extrabold text-[var(--app-text)]">24/7</div>
                            <div class="text-xs text-[var(--app-muted)]">Akses fleksibel</div>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="absolute -top-10 -left-10 h-32 w-32 rounded-3xl bg-[var(--app-primary-50)] blur-2xl"></div>
                    <div class="absolute -bottom-10 right-0 h-32 w-32 rounded-full bg-[var(--app-primary-10)] blur-2xl"></div>

                    <div class="relative rounded-[32px] border border-slate-200 bg-white/80 backdrop-blur shadow-2xl shadow-indigo-200/30 p-6">
                        <div class="flex items-center justify-between mb-6">
                            <div>
                                <div class="text-sm font-semibold text-[var(--app-muted)]">Rekomendasi Hari Ini</div>
                                <div class="text-xl font-bold">Pilihan Editor</div>
                            </div>
                            <div class="h-10 w-10 rounded-xl bg-[var(--app-primary)] text-white flex items-center justify-center shadow">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-center gap-4 rounded-2xl border border-slate-100 bg-white p-4">
                                <div class="h-16 w-12 rounded-xl bg-gradient-to-br from-indigo-600 to-slate-900 shadow"></div>
                                <div>
                                    <div class="text-sm font-bold">Laut Bercerita</div>
                                    <div class="text-xs text-[var(--app-muted)]">Leila S. Chudori</div>
                                </div>
                                <span class="ml-auto text-xs font-semibold text-[var(--app-primary)] bg-[var(--app-primary-50)] px-3 py-1 rounded-full">Fiksi</span>
                            </div>
                            <div class="flex items-center gap-4 rounded-2xl border border-slate-100 bg-white p-4">
                                <div class="h-16 w-12 rounded-xl bg-gradient-to-br from-amber-400 to-rose-500 shadow"></div>
                                <div>
                                    <div class="text-sm font-bold">Filosofi Teras</div>
                                    <div class="text-xs text-[var(--app-muted)]">Henry Manampiring</div>
                                </div>
                                <span class="ml-auto text-xs font-semibold text-[var(--app-primary)] bg-[var(--app-primary-50)] px-3 py-1 rounded-full">Self Dev</span>
                            </div>
                        </div>

                        <div class="mt-6 grid grid-cols-3 gap-3">
                            <div class="rounded-2xl bg-[var(--app-surface-muted)] px-3 py-4 text-center">
                                <div class="text-lg font-extrabold text-[var(--app-text)]">4.8</div>
                                <div class="text-[10px] uppercase tracking-widest text-[var(--app-muted)]">Rating</div>
                            </div>
                            <div class="rounded-2xl bg-[var(--app-surface-muted)] px-3 py-4 text-center">
                                <div class="text-lg font-extrabold text-[var(--app-text)]">120</div>
                                <div class="text-[10px] uppercase tracking-widest text-[var(--app-muted)]">Review</div>
                            </div>
                            <div class="rounded-2xl bg-[var(--app-surface-muted)] px-3 py-4 text-center">
                                <div class="text-lg font-extrabold text-[var(--app-text)]">250</div>
                                <div class="text-[10px] uppercase tracking-widest text-[var(--app-muted)]">Dipinjam</div>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -right-6 top-10 hidden lg:block">
                        <div class="rounded-3xl bg-white/90 border border-slate-200 shadow-xl px-5 py-4 w-48">
                            <div class="text-xs text-[var(--app-muted)] mb-2">Peminjaman Aktif</div>
                            <div class="text-3xl font-extrabold text-[var(--app-text)]">1.248</div>
                            <div class="mt-2 h-1.5 rounded-full bg-[var(--app-primary-50)] overflow-hidden">
                                <div class="h-full w-3/4 bg-[var(--app-primary)] rounded-full"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10 pb-16">
                <div class="rounded-[28px] border border-slate-100 bg-white/70 px-8 py-6 backdrop-blur">
                    <div class="grid gap-6 md:grid-cols-4 text-center">
                        <div class="text-sm font-semibold text-[var(--app-muted)]">Digunakan oleh</div>
                        <div class="text-lg font-bold tracking-wide">SMA Nusantara</div>
                        <div class="text-lg font-bold tracking-wide">SMK Digital</div>
                        <div class="text-lg font-bold tracking-wide">Madrasah Cerdas</div>
                    </div>
                </div>
            </section>

            <section class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10 pb-16">
                <div class="flex items-center justify-between mb-10">
                    <div>
                        <div class="text-sm font-semibold text-[var(--app-primary)]">Kenapa E-Pustaka</div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold font-[var(--app-font-display)]">Rapi, modern, dan sangat mudah dipakai.</h2>
                    </div>
                </div>
                <div class="grid gap-6 md:grid-cols-3">
                    <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
                        <div class="h-12 w-12 rounded-2xl bg-[var(--app-primary-50)] text-[var(--app-primary)] flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Koleksi terstruktur</h3>
                        <p class="text-sm text-[var(--app-muted)]">Kategori dan rekomendasi tampil jelas sehingga siswa cepat menemukan bacaan.</p>
                    </div>
                    <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
                        <div class="h-12 w-12 rounded-2xl bg-[var(--app-primary-50)] text-[var(--app-primary)] flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm0-5v2m0 14v2m7-7h2M3 12H1m16.95 4.95l1.41 1.41M4.64 5.64L3.22 4.22m13.73-1.41l1.41 1.41M4.64 18.36l-1.42 1.42"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Akses cepat</h3>
                        <p class="text-sm text-[var(--app-muted)]">Interface ringan dan responsif, cocok untuk laptop sekolah maupun perangkat siswa.</p>
                    </div>
                    <div class="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
                        <div class="h-12 w-12 rounded-2xl bg-[var(--app-primary-50)] text-[var(--app-primary)] flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 9H7a2 2 0 01-2-2V7a2 2 0 012-2h5l7 7v7a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold mb-2">Data siap pakai</h3>
                        <p class="text-sm text-[var(--app-muted)]">Pantau buku populer, pinjaman aktif, dan pergerakan stok dalam satu tempat.</p>
                    </div>
                </div>
            </section>

            <section class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10 pb-16">
                <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr] items-center">
                    <div class="rounded-[28px] border border-slate-100 bg-white p-8 shadow-sm">
                        <div class="text-sm font-semibold text-[var(--app-primary)] mb-3">Alur penggunaan</div>
                        <h3 class="text-2xl font-extrabold mb-6 font-[var(--app-font-display)]">Dari login sampai meminjam, cuma 3 langkah.</h3>
                        <div class="space-y-4">
                            <div class="flex items-start gap-4">
                                <div class="h-10 w-10 rounded-2xl bg-[var(--app-primary)] text-white flex items-center justify-center font-bold">1</div>
                                <div>
                                    <div class="font-bold">Masuk sebagai siswa</div>
                                    <div class="text-sm text-[var(--app-muted)]">Langsung tampil koleksi favorit dan rekomendasi terbaru.</div>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="h-10 w-10 rounded-2xl bg-[var(--app-primary)] text-white flex items-center justify-center font-bold">2</div>
                                <div>
                                    <div class="font-bold">Cari buku sesuai minat</div>
                                    <div class="text-sm text-[var(--app-muted)]">Filter kategori dan lihat detail buku dalam satu klik.</div>
                                </div>
                            </div>
                            <div class="flex items-start gap-4">
                                <div class="h-10 w-10 rounded-2xl bg-[var(--app-primary)] text-white flex items-center justify-center font-bold">3</div>
                                <div>
                                    <div class="font-bold">Pinjam tanpa ribet</div>
                                    <div class="text-sm text-[var(--app-muted)]">Status pinjaman langsung terlihat, admin tinggal memproses.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-[28px] border border-slate-100 bg-gradient-to-br from-white via-white to-[var(--app-primary-50)] p-8 shadow-sm">
                        <div class="text-sm font-semibold text-[var(--app-primary)]">Highlight</div>
                        <h3 class="text-2xl font-extrabold mt-2 mb-4 font-[var(--app-font-display)]">Dashboard admin yang rapi & fokus.</h3>
                        <p class="text-sm text-[var(--app-muted)] mb-6">Kelola kategori, buku, dan siswa dalam satu sidebar. Semua update real-time tanpa harus berpindah banyak halaman.</p>
                        <div class="rounded-2xl border border-slate-200 bg-white p-5">
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-xs font-semibold text-[var(--app-muted)]">Aktivitas Hari Ini</span>
                                <span class="text-xs font-semibold text-[var(--app-primary)]">+12%</span>
                            </div>
                            <div class="space-y-3">
                                <div class="h-2 rounded-full bg-[var(--app-primary-50)] overflow-hidden">
                                    <div class="h-full w-4/5 bg-[var(--app-primary)] rounded-full"></div>
                                </div>
                                <div class="flex justify-between text-xs text-[var(--app-muted)]">
                                    <span>Pinjaman baru</span>
                                    <span>48</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10 pb-20">
                <div class="rounded-[32px] bg-[var(--app-primary)] text-white px-8 py-12 md:px-12 md:py-16 shadow-2xl shadow-indigo-300/40">
                    <div class="grid gap-8 md:grid-cols-[1.2fr_0.8fr] items-center">
                        <div>
                            <div class="text-sm font-semibold uppercase tracking-widest text-indigo-100">Mulai sekarang</div>
                            <h3 class="text-3xl md:text-4xl font-extrabold mt-3 mb-4 font-[var(--app-font-display)]">Bangun budaya baca yang modern di sekolahmu.</h3>
                            <p class="text-sm text-indigo-100">Koleksi terstruktur, tampilan premium, dan alur kerja jelas untuk siswa maupun admin.</p>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-4">
                            <button onclick="openLoginModal()" class="inline-flex justify-center items-center px-6 py-3.5 text-sm font-bold rounded-xl text-[var(--app-primary)] bg-white hover:bg-indigo-50 transition-all">
                                Masuk & Mulai
                            </button>
                            <a href="{{ route('register') }}" class="inline-flex justify-center items-center px-6 py-3.5 text-sm font-bold rounded-xl border border-indigo-200/60 text-white hover:bg-indigo-500/30 transition-all">
                                Daftar Akun
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    @include('partials.login-modal')
</x-guest-layout>
