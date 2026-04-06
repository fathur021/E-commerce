<?php

namespace App\Livewire\User;

use App\Models\Cart as ShoppingCart;
use App\Models\Cartitem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.user')]
class Cart extends Component
{
    //variabel untuk cartItems
    public $cartItems = [];

    //variabel untuk total harga
    public $total = 0;


    //mount digunakan untuk load cart saat komponen di render pertama kali
    public function mount(): void
    {
        $this->loadCart();
    }


    //method untuk load cart dari database
    public function loadCart(): void
    {
        // Ambil cart beserta items dan produk terkait untuk user yang sedang login
        //cart dengan relasi items dan produk untuk menghitung total harga
        $cart = ShoppingCart::with('items.product')
        //pastikan hanya mengambil cart untuk user yang sedang login
            ->where('user_id', auth()->id())
        //ambil cart pertama untuk user yang sedang login
            ->first();

        // Jika cart ditemukan, ambil items-nya, jika tidak, gunakan koleksi kosong
        $this->cartItems = $cart?->items ?? collect();


        // Hitung total harga dengan menjumlahkan harga produk dikalikan dengan quantity untuk setiap item
        //collect berfungsi untuk mengubah array menjadi koleksi Laravel, 
        //sehingga kita bisa menggunakan method sum untuk menghitung total harga
        $this->total = collect($this->cartItems)->sum(function ($item) {
            // Pastikan untuk mengakses harga produk dengan benar, 
            // jika produk tidak ditemukan, gunakan harga 0
            return ($item->product->price ?? 0) * $item->qty;
        });
    }

    //method untuk menambah quantity item di cart
    public function increaseQty($cartItemId): void
    {
        //ambil cart item berdasarkan id dan pastikan cart item tersebut milik user yang sedang login
        /* where key digunakan untuk mencari record berdasarkan primary key lalu,
         whereHas digunakan untuk memfilter berdasarkan relasi */
        $cartItem = Cartitem::whereKey($cartItemId)
            ->whereHas('cart', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->first();

        //jika cart item ditemukan, tambahkan quantity-nya
        if ($cartItem) {
            //increment digunakan untuk menambah nilai qty di database secara langsung 
            // tanpa perlu memanggil save() setelahnya
            $cartItem->increment('qty');
        }

        //reload cart setelah update quantity
        $this->loadCart();
        //dispatch event untuk memberitahu komponen lain bahwa cart telah diperbarui
        $this->dispatch('cart-updated');
    }


    //method untuk mengurangi quantity item di cart
    public function decreaseQty($cartItemId): void
    {

        //ambil cart item berdasarkan id dan pastikan cart item tersebut milik user yang sedang login
        $cartItem = Cartitem::whereKey($cartItemId)
            ->whereHas('cart', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->first();

        //jika cart item ditemukan, kurangi quantity-nya
        if ($cartItem) {
            // Jika quantity lebih dari 1, kurangi quantity, jika tidak, hapus item dari cart
            if ($cartItem->qty > 1) {
                //decrement digunakan untuk mengurangi nilai qty di database secara langsung
                $cartItem->decrement('qty');
            // Jika quantity 1, hapus item dari cart
            } else {
                $cartItem->delete();
            }
        }

        $this->loadCart();
        $this->dispatch('cart-updated');
    }

    //method untuk menghapus item dari cart
    public function removeItem($cartItemId): void
    {
        //ambil cart item berdasarkan id dan pastikan cart item tersebut milik user yang sedang login
        $cartItem = Cartitem::whereKey($cartItemId)
            ->whereHas('cart', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->first();

            //jika cart item ditemukan, hapus item tersebut dari cart
        if ($cartItem) {
            //delete digunakan untuk menghapus record dari database
            $cartItem->delete();
        }

        $this->loadCart();
        $this->dispatch('cart-updated');
    }

    //method untuk checkout, saat ini hanya menampilkan pesan bahwa fitur checkout belum dibuat
    public function checkout(): void
    {
        //ambil cart untuk user yang sedang login
        $cart = ShoppingCart::with('items.product')
            ->where('user_id', auth()->id())
            ->first();

        //cek apakah cart memiliki items, jika tidak, tampilkan pesan error
        if (! $cart || $cart->items->isEmpty()) {
            session()->flash('error', 'Cart anda kosong, silahkan tambahkan produk ke cart sebelum checkout.');
            return;
        }

        try {
            DB::transaction(function () use ($cart) {
                $totalPrice = $cart->items->sum(function ($item) {
                    return ($item->product->price ?? 0) * $item->qty;
                });

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                ]);

                foreach ($cart->items as $item) {
                    $product = $item->product;

                    if (! $product) {
                        throw new \Exception('Produk pada cart tidak ditemukan.');
                    }

                    if ($product->stock < $item->qty) {
                        throw new \Exception("Stok untuk produk {$product->name} tidak cukup, silahkan kurangi quantity di cart.");
                    }

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'price' => $product->price,
                        'qty' => $item->qty,
                        'subtotal' => $product->price * $item->qty,
                    ]);

                    //kurangi stok produk sesuai dengan quantity yang dibeli
                    $product->decrement('stock', $item->qty);
                }

                $cart->items()->delete();
            });

            session()->flash('success', 'Checkout berhasil, pesanan anda sedang diproses.');
            $this->loadCart();
            $this->dispatch('cart-updated');
        } catch (\Throwable $th) {
            session()->flash('error', $th->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.user.cart');
    }
}
