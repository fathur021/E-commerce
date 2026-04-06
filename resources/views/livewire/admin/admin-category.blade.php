<div
    x-data="{ showModal: false }"
    x-on:open-category-modal.window="showModal = true"
    x-on:category-saved.window="showModal = false"
    class="space-y-6"
>
    <div class="w-full mx-auto bg-white shadow-md rounded-xl p-6">
        <div class="flex justify-between px-4 py-3">
            <h1 class="text-2xl font-bold text-gray-700">Kategori</h1>
            <button wire:click="openCreateModal" type="button" class="bg-blue-600 hover:bg-blue-700 text-white rounded-xl px-4 py-2">+ Tambah Kategori</button>
        </div>

        @if (session()->has('message'))
            <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-700">
                {{ session('message') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">Nama Kategori</th>
                        <th class="py-3 px-6 text-left">Slug</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-black text-sm ">
                    @forelse ($categories as $category)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 text-left whitespace-nowrap">
                            {{ $category->name }}
                        </td>
                        <td class="py-3 px-6 text-left whitespace-nowrap">
                            {{ $category->slug }}
                        </td>
                        <td class="py-3 px-6 text-center whitespace-nowrap">
                            <div class="flex justify-center gap-2">
                                <button wire:click="edit({{ $category->id }})" type="button" class="bg-yellow-500 hover:bg-yellow-600 text-white rounded-xl px-4 py-2">Edit</button>
                                <button
                                    @click="if (confirm('Yakin ingin menghapus kategori ini?')) { $wire.delete({{ $category->id }}) }"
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
                        <td colspan="3" class="py-3 px-6 text-center">Tidak ada kategori yang ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 px-4">
            {{ $categories->links() }}
        </div>
    </div>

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
            class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl"
        >
                <h2 class="mb-4 text-xl font-bold">{{ $categoryId ? 'Edit Kategori' : 'Tambah Kategori' }}</h2>

                <form wire:submit.prevent="save">
                    <div class="mb-4">
                        <label for="name" class="mb-2 block font-bold text-gray-700">Nama Kategori</label>
                        <input wire:model="name" type="text" id="name" name="name" class="w-full rounded-lg border px-3 py-2 focus:border-blue-300 focus:outline-none focus:ring">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="slug" class="mb-2 block font-bold text-gray-700">Slug</label>
                        <input wire:model="slug" type="text" id="slug" name="slug" class="w-full rounded-lg border px-3 py-2 focus:border-blue-300 focus:outline-none focus:ring">
                        @error('slug')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-2">
                        <button @click="showModal = false" type="button" class="rounded-xl bg-gray-500 px-4 py-2 text-white hover:bg-gray-600">Batal</button>
                        <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">{{ $categoryId ? 'Update' : 'Simpan' }}</button>
                    </div>
                </form>
        </div>
    </div>
</div>
