<?php

namespace App\Livewire\User;

use App\Models\Cart;
use App\Models\Cartitem;
use App\Models\products;
use Livewire\Component;
use Illuminate\View\View;
use Livewire\Attributes\Layout;

#[Layout('layouts.user')]
class Dashboard extends Component
{

    //property untuk menyimpan daftar produk yang akan ditampilkan di dashboard
    public $products = [];

    public function mount(): void
    {
        // Ditambahkan: ambil 10 produk terbaru berdasarkan created_at.
        $this->products = products::with('category')
            ->latest()
            ->take(10)
            ->get();
    }

    public function addToCart($productId)
    {
        //ambil atau buat cart untuk user yang sedang login
        $cart = Cart::firstOrCreate([
            'user_id' => auth()->id()
        ]);


        //cek apakah item sudah ada di cart, jika sudah ada, 
        //tambahkan quantity, jika belum, buat item baru di cart
        $item = Cartitem::where('cart_id',$cart->id)
        //menecek apakah produk sudah ada di cart dengan mencocokkan product_id
        ->where('product_id', $productId)
        //ambil item pertama yang cocok dengan kondisi di atas
        ->first();

        //jika item ditemukan
        if($item)
        {
            //maka tambahkan quantity-nya dengan increment, 
            $item->increment('qty');


        //jika item tidak ditemukan, buat item baru di cart dengan quantity 1
        }else{
            //create data untuk cart item baru dengan cart_id, product_id, dan qty 1
            Cartitem::create([
                'cart_id' => $cart->id,
                'product_id' => $productId,
                'qty' => 1
            ]);
        }

        //update cart badge dengan mengirim event 
        //'cart-updated' yang akan didengarkan oleh komponen 
        //CartBadge untuk memperbarui jumlah item di badge
        $this->dispatch('cart-updated');
    }


    public function render(): View
    {
        return view('livewire.user.dashboard');
    }
}
