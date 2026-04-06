<div
    x-data="{ showModal: false }"
    x-on:open-product-modal.window="showModal = true"
    x-on:product-saved.window="showModal = false"
    class="space-y-6"
>
    <div class="w-full mx-auto bg-white shadow-md rounded-xl p-6">
        <div class="flex justify-between px-4 py-3">
            <h1 class="text-2xl font-bold text-gray-700">Produk</h1>
            <button
                wire:click="openCreateModal"
                type="button"
                class="bg-blue-600 hover:bg-blue-700 text-white rounded-xl px-4 py-2"
            >
                + Tambah Produk
            </button>
        </div>

        @if (session()->has('message'))
            <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-700">
                {{ session('message') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 mt-4">
                <thead class="bg-gray-50">
                    <tr>
                        {{-- Ditambahkan: kolom gambar dan kategori untuk relasi produk. --}}
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gambar</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($products as $product)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                @if ($product->image)
                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="h-14 w-14 rounded-lg object-cover"
                                    >
                                @else
                                    <div class="flex h-14 w-14 items-center justify-center rounded-lg bg-gray-100 text-xs text-gray-500">
                                        No Image
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $product->name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $product->category->name ?? '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $product->stock }}</td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <button
                                        wire:click="edit({{ $product->id }})"
                                        type="button"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white rounded-xl px-4 py-2"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        @click="if (confirm('Yakin ingin menghapus produk ini?')) { $wire.delete({{ $product->id }}) }"
                                        type="button"
                                        class="bg-red-500 hover:bg-red-600 text-white rounded-xl px-4 py-2"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                Belum ada produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 px-4">
            {{ $products->links() }}
        </div>
    </div>

    {{-- Ditambahkan: modal form produk dengan upload gambar. --}}
    <div
        x-cloak
        x-show="showModal"
        x-transition.opacity
        @keydown.escape.window="showModal = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 px-4"
    >
        <div
            @click.away="showModal = false"
            x-transition
            class="w-full max-w-2xl rounded-lg bg-white p-6 shadow-xl"
        >
            <h2 class="mb-4 text-xl font-bold">{{ $productId ? 'Edit Produk' : 'Tambah Produk' }}</h2>

            <form wire:submit.prevent="save" class="space-y-4">
                <div>
                    <label for="category_id" class="mb-2 block font-bold text-gray-700">Kategori</label>
                    <select wire:model="category_id" id="category_id" class="w-full rounded-lg border px-3 py-2 focus:border-blue-300 focus:outline-none focus:ring">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="mb-2 block font-bold text-gray-700">Nama Produk</label>
                    <input wire:model="name" type="text" id="name" class="w-full rounded-lg border px-3 py-2 focus:border-blue-300 focus:outline-none focus:ring">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-2 block font-bold text-gray-700">Deskripsi</label>
                    <textarea wire:model="description" id="description" rows="3" class="w-full rounded-lg border px-3 py-2 focus:border-blue-300 focus:outline-none focus:ring"></textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label for="price" class="mb-2 block font-bold text-gray-700">Harga</label>
                        <input wire:model="price" type="number" id="price" min="0" class="w-full rounded-lg border px-3 py-2 focus:border-blue-300 focus:outline-none focus:ring">
                        @error('price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stock" class="mb-2 block font-bold text-gray-700">Stok</label>
                        <input wire:model="stock" type="number" id="stock" min="0" class="w-full rounded-lg border px-3 py-2 focus:border-blue-300 focus:outline-none focus:ring">
                        @error('stock')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="image" class="mb-2 block font-bold text-gray-700">Gambar Produk</label>
                    <input wire:model="image" type="file" id="image" class="w-full rounded-lg border px-3 py-2">
                    <p class="mt-1 text-xs text-gray-500">Format: jpg, png, webp. Maksimal 2MB.</p>
                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <div wire:loading wire:target="image" class="mt-2 text-sm text-blue-600">
                        Uploading...
                    </div>

                    @if ($image)
                        <div class="mt-3">
                            <p class="mb-2 text-sm font-medium text-gray-700">Preview gambar baru</p>
                            <img src="{{ $image->temporaryUrl() }}" alt="Preview gambar baru" class="h-24 w-24 rounded-lg object-cover">
                        </div>
                    @elseif ($currentImage)
                        <div class="mt-3">
                            <p class="mb-2 text-sm font-medium text-gray-700">Gambar saat ini</p>
                            <img src="{{ asset('storage/' . $currentImage) }}" alt="Gambar saat ini" class="h-24 w-24 rounded-lg object-cover">
                        </div>
                    @endif
                </div>

                <div class="flex justify-end gap-2">
                    <button @click="showModal = false" type="button" class="rounded-xl bg-gray-500 px-4 py-2 text-white hover:bg-gray-600">
                        Batal
                    </button>
                    <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                        {{ $productId ? 'Update' : 'Simpan' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
