<div 
    x-data="{showReadReview:false}" @open-read-review-modal.window="showReadReview=true"
    @keydown.escape.window="showReadReview = false; $wire.closeReadReviews()"
>
    {{-- Header --}}
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-slate-900">Semua Produk</h1>
        <p class="mt-2 text-gray-500">Temukan produk yang kamu cari</p>
    </div>

    {{-- Search & Filter --}}
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-4 sm:flex-row">
            {{-- Input Pencarian --}}
            <div class="flex-1">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari produk..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-slate-500 focus:ring-slate-500" />
            </div>

            {{-- Dropdown Filter Kategori --}}
            <div>
                <select wire:model.live="categoryFilter"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-slate-500 focus:ring-slate-500 sm:w-48">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Grid Produk --}}
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @forelse ($products as $product)
                <div
                    class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md">
                    {{-- Gambar Produk --}}
                    @if ($product->image)
                        <img class="h-52 w-full object-cover" src="{{ asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}" />
                    @else
                        <div class="flex h-52 w-full items-center justify-center bg-gray-100 text-sm text-gray-400">
                            Belum ada gambar
                        </div>
                    @endif

                    {{-- Info Produk --}}
                    <div class="p-4">
                        {{-- Badge Kategori --}}
                        <span
                            class="inline-block rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                            {{ $product->category->name ?? 'Tanpa Kategori' }}
                        </span>

                        {{-- Nama Produk --}}
                        <h3 class="mt-2 text-base font-semibold text-slate-900 line-clamp-2">
                            {{ $product->name }}
                        </h3>

                        {{-- Deskripsi singkat --}}
                        <p class="mt-1 text-sm text-gray-500 line-clamp-2">
                            {{ $product->description ?: 'Produk terbaru dari toko kami.' }}
                        </p>

                        {{-- Harga & Stok --}}
                        <div class="mt-3">
                            <span class="text-lg font-bold text-slate-900">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                            <p class="text-xs text-gray-400">Stok: {{ $product->stock }}</p>
                        </div>

                        {{-- Rating (tetap ditampilkan) --}}
                        @php
                            $avg = $product->reviews->avg('rating');
                            $total = $product->reviews->count();
                        @endphp
                        <div class="mt-2 flex items-center gap-1">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="h-4 w-4 {{ $i <= round($avg) ? 'text-yellow-400' : 'text-gray-300' }}"
                                    fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endfor
                            <span class="text-xs text-gray-500">({{ $total }})</span>
                        </div>

                        <button wire:click="readReviews({{ $product->id }})"
                            class="mt-3 w-full rounded-lg border border-blue-500 text-blue-600 px-4 py-2 text-sm font-medium transition hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            💬 Lihat Ulasan
                        </button>

                        {{-- Tombol Tambah ke Cart --}}
                        <button wire:click="addToCart({{ $product->id }})"
                            class="mt-2 w-full rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-800">
                            + Tambah ke Cart
                        </button>
                    </div>
                </div>
            @empty
                <div
                    class="col-span-full rounded-xl border border-dashed border-gray-300 bg-gray-50 p-10 text-center text-gray-500">
                    Produk tidak ditemukan.
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </div>
    {{-- Modal Lihat Ulasan --}}
    @if ($selectedProduct)
        <div x-cloak x-show="showReadReview" x-transition.opacity 
             class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 px-4">
             
            <div @click.away="showReadReview = false; $wire.closeReadReviews()" 
                 x-show="showReadReview" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="w-full max-w-lg rounded-xl bg-white p-6 shadow-xl max-h-[80vh] overflow-y-auto">
                 
                <div class="flex justify-between items-center mb-4 border-b pb-3">
                    <h2 class="text-lg font-bold text-gray-800">Ulasan: {{ $selectedProduct->name }}</h2>
                    <button @click="showReadReview = false; $wire.closeReadReviews()" class="text-gray-400 hover:text-red-500 text-3xl font-bold leading-none">&times;</button>
                </div>

                <div class="space-y-4">
                    @forelse ($selectedProduct->reviews as $review)
                        <div class="border-b pb-4">
                            <div class="flex justify-between items-start">
                                <div class="flex items-center gap-2">
                                    <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xs">
                                        {{ strtoupper(substr($review->user->name, 0, 1)) }}
                                    </div>
                                    <span class="font-semibold text-gray-800 text-sm">{{ $review->user->name }}</span>
                                </div>
                                <span class="text-xs text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                            
                            <div class="text-yellow-400 text-sm my-2 ml-10">
                                @for ($i = 1; $i <= 5; $i++)
                                    {!! $i <= $review->rating ? '★' : '<span class="text-gray-300">★</span>' !!}
                                @endfor
                            </div>
                            <p class="text-sm text-gray-700 mt-1 ml-10">{{ $review->comment }}</p>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <span class="text-4xl">📭</span>
                            <p class="text-gray-500 mt-2">Belum ada ulasan untuk produk ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
