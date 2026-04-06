<?php

namespace App\Livewire\User;

use App\Models\Order as ModelsOrder;
use App\Models\Review;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.user')]
class Order extends Component
{
    public $orders = [];
    public $reviewedProductIds = [];

    public $reviewProductId = null;
    public $reviewRating = 5;
    public $reviewComment = '';

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->orders = ModelsOrder::with('items.product')
            ->where('user_id', auth()->id())
            ->latest() // Biar pesanan terbaru di atas
            ->get();

        // Cari tahu ID produk mana saja yang sudah di-review sama user ini
        $this->reviewedProductIds = Review::where('user_id', auth()->id())
            ->pluck('product_id')->toArray();
    }

    public function openReview($productId)
    {
        $this->reviewProductId = $productId;
        $this->reviewRating = 5;
        $this->reviewComment = '';
        $this->dispatch('open-review-modal');
    }

    public function closeReview()
    {
        $this->reviewProductId = null;
    }

    public function submitReview()
    {
        $this->validate([
            'reviewRating' => 'required|integer|min:1|max:5',
            'reviewComment' => 'required|string|min:10|max:500' // Komentar minimal 10 karakter
        ]);

        Review::create([
            'user_id' => auth()->id(),
            'product_id' => $this->reviewProductId,
            'rating' => $this->reviewRating,
            'comment' => $this->reviewComment
        ]);

        $this->reviewProductId = null;
        $this->reviewRating = 5;
        $this->reviewComment = '';
        
        $this->loadData(); // Refresh data supaya tombol berubah
        session()->flash('message', 'Review berhasil ditambahkan!');
    }

    public function render()
    {
        return view('livewire.user.order');
    }
}
