<x-app-layout>
    <div class="bg-white border-b border-gray-200 shadow-sm relative overflow-hidden">
        <div class="absolute inset-0 z-0 bg-gradient-to-r from-indigo-50 to-white"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 relative z-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Katalog Buku</h1>
                <p class="text-gray-500">Temukan ribuan buku dan literatur pendukung untuk studi Anda.</p>
            </div>
            <div class="relative w-full md:w-[400px]">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" /></svg>
                </div>
                <input type="text" class="block w-full pl-10 pr-3 py-3.5 border border-gray-300 rounded-2xl leading-5 bg-white placeholder-gray-400 focus:outline-none focus:placeholder-gray-300 focus:ring-2 focus:ring-[#4f46e5] focus:border-transparent sm:text-sm transition duration-150 ease-in-out shadow-sm" placeholder="Cari judul buku, penulis...">
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @if($books->isEmpty())
            <div class="bg-white rounded-3xl p-16 text-center border-2 border-dashed border-gray-200">
                <div class="inline-flex justify-center items-center w-20 h-20 rounded-full bg-indigo-50 text-[#4f46e5] mb-4">
                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-1">Belum Ada Buku</h3>
                <p class="text-md text-gray-500 max-w-sm mx-auto">Kami sedang dalam proses menambahkan berbagai koleksi buku menarik ke dalam perpustakaan. Kembali lagi nanti!</p>
            </div>
        @else
            <!-- Filters & Sort placeholder -->
            <div class="flex items-center justify-between mb-8">
                <div class="text-sm font-medium text-gray-500">Menampilkan {{ count($books) }} buku</div>
                <div class="flex gap-2">
                    <select class="border-gray-200 text-sm font-medium rounded-xl text-gray-600 outline-none focus:ring-[#4f46e5] focus:border-[#4f46e5] py-2 pl-3 pr-8">
                        <option>Terbaru</option>
                        <option>Terpopuler</option>
                        <option>A - Z</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-8">
                @foreach($books as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
