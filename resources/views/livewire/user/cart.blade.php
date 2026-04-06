<div>
   <div class="mx-auto max-w-5xl px-4 py-10">
    <h1 class="mb-6 text-2xl font-bold">Keranjang Belanja</h1>

    @if (session()->has('message'))
        <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-700">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('success'))
        <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 rounded-lg bg-red-100 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if (count($cartItems) > 0)
        <div class="space-y-4">
            @foreach ($cartItems as $item)
                <div class="flex items-center justify-between rounded-xl border p-4 shadow-sm">
                    <div class="flex items-center gap-4">
                        @if ($item->product?->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" class="h-20 w-20 rounded-lg object-cover" alt="{{ $item->product->name }}">
                        @else
                            <div class="flex h-20 w-20 items-center justify-center rounded-lg bg-gray-100 text-sm text-gray-500">
                                No Image
                            </div>
                        @endif

                        <div>
                            <h2 class="font-semibold">{{ $item->product->name ?? 'Produk tidak ditemukan' }}</h2>
                            <p class="text-sm text-gray-500">Rp {{ number_format($item->product->price ?? 0, 0, ',', '.') }}</p>
                            <p class="text-sm text-gray-500">
                                Subtotal: Rp {{ number_format(($item->product->price ?? 0) * $item->qty, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>

                    

                    <div class="flex items-center gap-2">
                        <button wire:click="decreaseQty({{ $item->id }})" class="rounded bg-gray-200 px-3 py-1">-</button>
                        <span>{{ $item->qty }}</span>
                        <button wire:click="increaseQty({{ $item->id }})" class="rounded bg-gray-200 px-3 py-1">+</button>
                        <button wire:click="removeItem({{ $item->id }})" class="rounded bg-red-500 px-3 py-1 text-white">
                            Hapus
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
        

        <div class="mt-8 rounded-xl bg-gray-100 p-4">
            <h2 class="text-lg font-bold">
                Total: Rp {{ number_format($total, 0, ',', '.') }}
            </h2>
                <button
        wire:click="checkout"
        class="mt-4 rounded-lg bg-black px-4 py-2 text-white hover:bg-gray-800"
    >
        Checkout
    </button>
        </div>
    @else
        <div class="rounded-xl border border-dashed p-10 text-center text-gray-500">
            Keranjang masih kosong.
        </div>
    @endif
</div>

</div>
