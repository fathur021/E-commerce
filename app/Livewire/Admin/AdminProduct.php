<?php

namespace App\Livewire\Admin;

use App\Models\category;
use App\Models\products;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;


#[Layout('layouts.admin')]
class AdminProduct extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $productId = null;
    public $category_id;
    public $name;
    public $description;
    public $price;
    public $stock;
    public $image;
    public $currentImage = null;

    public $categories = [];

    public function mount()
    {
        // Diubah: kategori dimuat untuk dropdown relasi produk.
        $this->categories = category::orderBy('name')->get();
    }

    public function openCreateModal()
    {
        $this->resetValidation();
        // Ditambahkan: reset juga gambar lama saat membuka form tambah.
        $this->reset(['productId', 'category_id', 'name', 'description', 'price', 'stock', 'image', 'currentImage']);

        $this->dispatch('open-product-modal');
    }

    public function save()
    {
        $validated = $this->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'nullable',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $isEditing = filled($this->productId);
        $imagePath = $this->currentImage;

        // Ditambahkan: jika ada gambar baru, simpan ke storage dan hapus gambar lama saat edit.
        if ($this->image) {
            if ($isEditing && $this->currentImage) {
                Storage::disk('public')->delete($this->currentImage);
            }

            $imagePath = $this->image->store('products', 'public');
        }

        products::updateOrCreate(
            ['id' => $this->productId],
            [
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'description' => $validated['description'],
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'image' => $imagePath,
            ]
        );

        session()->flash('message', $isEditing
            ? 'Produk berhasil diperbarui.'
            : 'Produk berhasil ditambahkan.');

        $this->reset(['productId', 'category_id', 'name', 'description', 'price', 'stock', 'image', 'currentImage']);
        $this->dispatch('product-saved');
    }

    public function edit($id)
    {
        $product = products::findOrFail($id);
        $this->productId = $product->id;
        $this->category_id = $product->category_id;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->stock = $product->stock;
        // Diubah: gambar lama dipisah dari file upload baru.
        $this->currentImage = $product->image;
        $this->image = null;

        $this->dispatch('open-product-modal');
    }

    public function delete($id)
    {
        $product = products::findOrFail($id);
        // Ditambahkan: hapus file gambar dari storage saat produk dihapus.
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        session()->flash('message', 'Produk berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.admin.admin-product',[
            // Diubah: eager load category agar nama kategori bisa langsung dipakai di tabel.
            'products' => products::with('category')->latest()->paginate(10)
        ]);
    }
}
