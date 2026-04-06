<?php

namespace App\Livewire\User;

use App\Models\Cart;
use App\Models\Cartitem;
use App\Models\category;
use App\Models\products;
use Livewire\Component;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;

#[Layout('layouts.user')]
class ProductList extends Component
{
    use WithPagination;

    // Property untuk pencarian & filter
    public string $search = '';
    public string $categoryFilter = '';

    // public $showReviewModal = false;

    public $selectedProductId = null;

    public function readReviews($productId)
    {
        $this->selectedProductId = $productId;
        // $this->showReviewModal = true;

        $this->dispatch('open-read-review-modal');
    }

    public function closeReadReviews()
    {
        
        $this->selectedProductId = null;
    }

    // Reset ke halaman 1 setiap kali search/filter berubah
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryFilter(): void
    {
        $this->resetPage();
    }

    // Method addToCart (sama seperti di Dashboard)
    public function addToCart($productId)
    {
        $cart = Cart::firstOrCreate([
            'user_id' => auth()->id()
        ]);

        $item = Cartitem::where('cart_id', $cart->id)
            ->where('product_id', $productId)
            ->first();

        if ($item) {
            $item->increment('qty');
        } else {
            Cartitem::create([
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'qty' => 1
            ]);
        }

        $this->dispatch('cart-updated');
    }

    public function render(): View
    {
        // Query produk dengan pencarian, filter, dan pagination
        $products = products::with(['category', 'reviews'])
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->when($this->categoryFilter, function ($query) {
                $query->where('category_id', $this->categoryFilter);
            })
            ->latest()
            ->paginate(12);

        // Ambil semua kategori untuk dropdown filter
        $categories = category::all();

        $selectedProduct = null;
        if ($this->selectedProductId) {
            $selectedProduct = products::with('reviews.user')->find($this->selectedProductId);
        }

        return view('livewire.user.product-list', [
            'products' => $products,
            'categories' => $categories,
            'selectedProduct' => $selectedProduct,
        ]);
    }
}
