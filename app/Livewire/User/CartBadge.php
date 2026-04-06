<?php

namespace App\Livewire\User;

use App\Models\Cart;
use Livewire\Attributes\On;
use Livewire\Component;

class CartBadge extends Component
{
    //property untuk menyimpan jumlah item di cart, defaultnya 0
    public int $cartCount = 0;

    public function mount(): void
    {
        $this->refreshCartCount();
    }


    //method untuk menyegarkan jumlah item di cart badge, dipanggil setiap kali ada perubahan di cart
    #[On('cart-updated')]

    //method ini akan dipanggil setiap kali event 
    //'cart-updated' dipicu, 
    //biasanya setelah ada perubahan di cart seperti menambah, mengurangi, 
    //atau menghapus item
    public function refreshCartCount(): void
    {
        //ambil cart beserta items untuk user yang sedang login
        $cart = Cart::with('items')
            ->where('user_id', auth()->id())
            ->first();
        //hitung jumlah total item di cart dengan menjumlahkan quantity dari setiap item
        $this->cartCount = (int) ($cart?->items->sum('qty') ?? 0);
    }

    public function render()
    {
        return view('livewire.user.cart-badge');
    }
}
