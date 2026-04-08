<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl text-gray-800 font-bold">Edit Buku</h1>
            </div>
            <div>
                <a href="{{ route('admin.books.index') }}" class="text-sm font-medium text-indigo-500 hover:text-indigo-600">&lt;- Kembali</a>
            </div>
        </div>

        <div class="bg-white shadow-lg rounded-sm border border-slate-200">
            <div class="px-5 py-4">
                <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium mb-1" for="title">Judul Buku <span class="text-rose-500">*</span></label>
                            <input id="title" class="form-input w-full px-3 py-2 border rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('title') border-rose-500 @else border-slate-300 @enderror" type="text" name="title" value="{{ old('title', $book->title) }}" required />
                            @error('title')<div class="text-xs mt-1 text-rose-500">{{ $message }}</div>@enderror
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium mb-1" for="author">Penulis <span class="text-rose-500">*</span></label>
                            <input id="author" class="form-input w-full px-3 py-2 border rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('author') border-rose-500 @else border-slate-300 @enderror" type="text" name="author" value="{{ old('author', $book->author) }}" required />
                            @error('author')<div class="text-xs mt-1 text-rose-500">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1" for="publisher">Penerbit</label>
                            <input id="publisher" class="form-input w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" type="text" name="publisher" value="{{ old('publisher', $book->publisher) }}" />
                            @error('publisher')<div class="text-xs mt-1 text-rose-500">{{ $message }}</div>@enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1" for="isbn">ISBN</label>
                                <input id="isbn" class="form-input w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" />
                                @error('isbn')<div class="text-xs mt-1 text-rose-500">{{ $message }}</div>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1" for="pages">Jumlah Halaman</label>
                                <input id="pages" class="form-input w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" type="number" name="pages" value="{{ old('pages', $book->pages) }}" />
                                @error('pages')<div class="text-xs mt-1 text-rose-500">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1" for="stock">Stok (Jumlah Tersedia) <span class="text-rose-500">*</span></label>
                            <input id="stock" class="form-input w-full px-3 py-2 border rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('stock') border-rose-500 @else border-slate-300 @enderror" type="number" name="stock" value="{{ old('stock', $book->stock) }}" min="0" required />
                            @error('stock')<div class="text-xs mt-1 text-rose-500">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1" for="category_id">Kategori</label>
                            <select id="category_id" name="category_id" class="form-select w-full px-3 py-2 border rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('category_id') border-rose-500 @else border-slate-300 @enderror">
                                <option value="">Umum</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="text-xs mt-1 text-rose-500">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1" for="cover">Cover Buku (Kosongkan jika tidak ingin mengubah)</label>
                            @if($book->cover)
                                <div id="current-cover-container" class="mb-2">
                                    <img src="{{ $book->cover }}" alt="Cover" class="h-20 rounded shadow-sm" />
                                </div>
                            @endif
                            <input id="cover" class="form-input w-full px-3 py-2 border rounded-md shadow-sm border-slate-300" type="file" accept="image/*" />
                            <input type="hidden" name="cropped_cover" id="cropped_cover">
                            
                            <div id="preview-container" class="mt-4 hidden">
                                <p class="text-xs text-slate-500 mb-2">Preview Cover Baru:</p>
                                <img id="cropped-preview" src="" class="h-48 rounded shadow-md border border-slate-200">
                            </div>
                            @error('cropped_cover')<div class="text-xs mt-1 text-rose-500">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1" for="description">Deskripsi Singkat <span class="text-rose-500">*</span></label>
                            <textarea id="description" class="form-textarea w-full px-3 py-2 border rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 @error('description') border-rose-500 @else border-slate-300 @enderror" name="description" rows="4" required>{{ old('description', $book->description) }}</textarea>
                            @error('description')<div class="text-xs mt-1 text-rose-500">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mt-6">
                        <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white font-medium py-2 px-6 rounded shadow transition-all transform active:scale-95">Perbarui Buku</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Crop Modal -->
    <div id="crop-modal" class="fixed inset-0 z-[9999] hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <!-- Overlay overlay -->
        <div class="fixed inset-0 bg-slate-900/90 transition-opacity"></div>
        
        <div class="fixed inset-0 overflow-y-auto">
            <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl">
                    <!-- Action Header (Moved to top) -->
                    <div class="bg-indigo-50 px-4 py-4 sm:px-6 flex justify-between items-center border-b border-indigo-100 relative" style="z-index: 1000000 !important;">
                        <h3 class="text-lg font-bold text-indigo-900">Potong Cover</h3>
                        <div class="flex gap-2">
                            <button type="button" id="btn-cancel-crop" 
                                style="cursor: pointer !important; pointer-events: all !important;"
                                class="inline-flex justify-center rounded-lg border border-slate-300 shadow-sm px-4 py-2 bg-white text-sm font-medium text-slate-700 hover:bg-slate-50 focus:outline-none transition-all">
                                Batal
                            </button>
                            <button type="button" id="btn-crop" 
                                style="cursor: pointer !important; pointer-events: all !important;"
                                class="inline-flex justify-center rounded-lg border border-transparent shadow-sm px-5 py-2 bg-[var(--app-primary)] text-sm font-bold text-white hover:bg-indigo-700 focus:outline-none transition-all transform active:scale-95">
                                Potong & Simpan
                            </button>
                        </div>
                    </div>

                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                                <div class="mt-2 w-full bg-slate-100 rounded-xl overflow-hidden shadow-inner border border-slate-200" style="max-height: 55vh;">
                                    <img id="image-to-crop" src="" class="max-w-full block">
                                </div>
                                <p class="mt-4 text-xs text-slate-500 flex items-center gap-1">
                                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Geser atau sesuaikan area potong. Resolusi target: 640x853.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let cropper;
        const cropModal = document.getElementById('crop-modal');
        const imageToCrop = document.getElementById('image-to-crop');
        const coverInput = document.getElementById('cover');
        const croppedCoverInput = document.getElementById('cropped_cover');
        const croppedPreview = document.getElementById('cropped-preview');
        const previewContainer = document.getElementById('preview-container');
        const currentCoverContainer = document.getElementById('current-cover-container');

        coverInput.addEventListener('change', function (e) {
            const files = e.target.files;
            if (files && files.length > 0) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    imageToCrop.src = event.target.result;
                    
                    // Ensure the image is loaded before showing modal and initializing cropper
                    imageToCrop.onload = function() {
                        cropModal.classList.remove('hidden');
                        
                        if (cropper) {
                            cropper.destroy();
                        }
                        
                        cropper = new Cropper(imageToCrop, {
                            aspectRatio: 640 / 853,
                            viewMode: 1,
                            background: false,
                            responsive: true,
                            autoCropArea: 1,
                            ready() {
                                console.log('Cropper is ready (Edit Form)');
                            }
                        });
                        // Reset onload to avoid recursion
                        imageToCrop.onload = null;
                    };
                };
                reader.readAsDataURL(files[0]);
            }
        });

        document.getElementById('btn-crop').addEventListener('click', function () {
            console.log('Button "Potong & Simpan" clicked (Edit Form)');
            if (cropper) {
                console.log('Cropper instance found, creating canvas...');
                const canvas = cropper.getCroppedCanvas({
                    width: 640,
                    height: 853,
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high',
                });
                
                if (canvas) {
                    console.log('Canvas created successfully');
                    const base64data = canvas.toDataURL('image/jpeg', 0.9);
                    croppedCoverInput.value = base64data;
                    croppedPreview.src = base64data;
                    previewContainer.classList.remove('hidden');
                    if (currentCoverContainer) currentCoverContainer.classList.add('hidden');
                    cropModal.classList.add('hidden');
                    console.log('Crop saved and modal closed');
                } else {
                    console.error('Failed to create canvas');
                    alert('Gagal memproses gambar. Silakan coba lagi.');
                }
            } else {
                console.error('Cropper instance not found');
            }
        });

        document.getElementById('btn-cancel-crop').addEventListener('click', function () {
            cropModal.classList.add('hidden');
            if (!croppedCoverInput.value) {
                coverInput.value = '';
            }
        });
    </script>
</x-app-layout>
