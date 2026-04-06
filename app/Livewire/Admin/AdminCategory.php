<?php

namespace App\Livewire\Admin;

use App\Models\category;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class AdminCategory extends Component
{
    use WithPagination;
    public $categoryId = null;
    public $name;
    public $slug;

    public function openCreateModal()
    {
        $this->resetValidation();
        $this->reset(['categoryId', 'name', 'slug']);

        $this->dispatch('open-category-modal');
    }

    public function save()
    {
        $this->validate([
            'name' => 'required',
            'slug' => ['required', Rule::unique('categories', 'slug')->ignore($this->categoryId)],
        ]);

        $isEditing = filled($this->categoryId);

        category::updateOrCreate(
            ['id' => $this->categoryId],
            [
                'name' => $this->name,
                'slug' => $this->slug,
            ]
        );

        session()->flash('message', $isEditing
            ? 'Kategori berhasil diperbarui.'
            : 'Kategori berhasil ditambahkan.');

        $this->reset(['categoryId', 'name', 'slug']);
        $this->dispatch('category-saved');
    }

    public function edit($id)
    {
        $kategori = category::findOrFail($id);
        $this->categoryId = $kategori->id;
        $this->name = $kategori->name;
        $this->slug = $kategori->slug;

        $this->dispatch('open-category-modal');
    }

    public function delete($id)
    {
        $kategori = category::findOrFail($id);
        $kategori->delete();

        session()->flash('message', 'Kategori berhasil dihapus.');
    }

    public function render()
    {
        $categories = category::latest()->paginate(10);
        return view('livewire.admin.admin-category', [
            'categories' => $categories
        ]);
    }
}
