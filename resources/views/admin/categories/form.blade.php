<x-app-layout>
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl text-slate-800 font-bold">{{ isset($category) ? 'Edit Kategori' : 'Tambah Kategori' }} ✨</h1>
        </div>

        <div class="bg-white p-6 shadow-lg rounded-sm border border-slate-200 lg:w-1/2">
            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-600 rounded">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST">
                @csrf
                @if(isset($category))
                    @method('PUT')
                @endif

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1" for="name">Nama Kategori</label>
                    <input id="name" name="name" class="form-input w-full rounded border-gray-300" type="text" value="{{ old('name', $category->name ?? '') }}" required />
                </div>

                <div class="mt-6 flex justify-end space-x-2">
                    <a href="{{ route('admin.categories.index') }}" class="btn bg-white border-slate-200 hover:border-slate-300 text-slate-600 px-4 py-2 rounded">Batal</a>
                    <button type="submit" class="btn bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded">
                        {{ isset($category) ? 'Simpan Perubahan' : 'Tambah Kategori' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
