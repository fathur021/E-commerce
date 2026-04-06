<div x-data="{ showReview: false }" x-on:open-review-modal.window="showReview = true">
    <div class="mx-auto max-w-5xl px-4 py-10">
        <h1 class="mb-6 text-2xl font-bold">Pesanan Saya</h1>

        @if (session()->has('message'))
            <div class="mb-4 rounded-lg bg-green-100 px-4 py-3 text-sm text-green-700">
                {{ session('message') }}
            </div>
        @endif

        @forelse ($orders as $order)
            <div class="mb-6 rounded-xl border p-4 shadow-sm bg-white">
                <div class="mb-3 flex items-center justify-between border-b pb-3">
                    <div>
                        <h2 class="font-bold text-gray-800">Order #{{ $order->id }}</h2>
                        <p class="text-sm text-gray-500">
                            {{ $order->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y H:i') }} WIB
                        </p>
                    </div>
                    @php
                        $statusColors = [
                            'pending'    => 'bg-yellow-100 text-yellow-700',
                            'diproses'   => 'bg-blue-100 text-blue-700',
                            'dikirim'    => 'bg-indigo-100 text-indigo-700',
                            'disetujui'  => 'bg-emerald-100 text-emerald-700',
                            'selesai'    => 'bg-green-100 text-green-700',
                            'ditolak'    => 'bg-red-100 text-red-700',
                        ];
                        $color = $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700';
                    @endphp
                    <span class="rounded bg-yellow-100 px-3 py-1 text-sm font-semibold {{ $color }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <div class="space-y-4">
                    @foreach ($order->items as $item)
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-4">
                                @if ($item->product?->image)
                                    <img
                                        src="{{ asset('storage/' . $item->product->image) }}"
                                        alt="{{ $item->product->name }}"
                                        class="h-16 w-16 rounded-lg object-cover border"
                                    >
                                @else
                                    <div class="flex h-16 w-16 items-center justify-center rounded-lg bg-gray-100 text-xs text-gray-500 border">
                                        No Image
                                    </div>
                                @endif

                                <div>
                                    <p class="font-medium text-gray-800">{{ $item->product->name ?? 'Produk tidak ditemukan' }}</p>
                                    <p class="text-sm text-gray-500 mb-1">
                                        Qty: {{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="text-right flex flex-col justify-end items-end">
                                <p class="font-bold text-gray-800 mb-2">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </p>
                                
                                {{-- Tombol Review hanya muncul jika status pesanan disetujui (selesai) --}}
                                @if ($order->status === 'disetujui' || $order->status === 'selesai')
                                    @if (in_array($item->product_id, $reviewedProductIds))
                                        <button disabled class="rounded border border-gray-300 bg-gray-100 px-3 py-1 text-xs text-gray-500 cursor-not-allowed">
                                            Sudah Direview
                                        </button>
                                    @else
                                        @if($item->product)
                                        <button wire:click="openReview({{ $item->product_id }})" class="rounded border border-blue-500 text-blue-600 px-3 py-1 text-xs hover:bg-blue-50 transition">
                                            ⭐ Beri Review
                                        </button>
                                        @endif
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 pt-4 border-t text-right">
                    <span class="text-sm text-gray-500 mr-2">Total Belanja:</span>
                    <span class="text-lg font-bold text-blue-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        @empty
            <div class="rounded-xl border border-dashed p-10 text-center text-gray-500">
                Belum ada pesanan. Yuk belanja sekarang!
            </div>
        @endforelse
    </div>

    {{-- Modal Review --}}
    @if ($reviewProductId)
        <div x-cloak x-show="showReview" x-transition.opacity
            @keydown.escape.window="showReview = false; $wire.closeReview()"
            class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 px-4">
            
            <div @click.away="showReview = false; $wire.closeReview()" x-transition
                class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">
                
                <h2 class="mb-4 text-xl font-bold text-gray-800 border-b pb-2">Beri Penilaian Produk</h2>

                <form wire:submit.prevent="submitReview">
                    <div class="mb-5">
                        <label class="mb-2 block font-medium text-gray-700 text-sm">Berikan Bintang</label>
                        <div class="flex gap-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <button type="button" wire:click="$set('reviewRating', {{ $i }})"
                                    class="text-3xl focus:outline-none transition-colors {{ $i <= $reviewRating ? 'text-yellow-400' : 'text-gray-300 hover:text-yellow-200' }}">
                                    ★
                                </button>
                            @endfor
                        </div>
                        @error('reviewRating') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-5">
                        <label class="mb-2 block font-medium text-gray-700 text-sm">Komentar / Ulasan</label>
                        <textarea wire:model="reviewComment" rows="4"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-400 focus:outline-none focus:ring-1 focus:ring-blue-400"
                            placeholder="Bagaimana kualitas produk ini? (Minimal 10 karakter)"></textarea>
                        @error('reviewComment') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-3 pt-2">
                        <button @click="showReview = false; $wire.closeReview()" type="button"
                            class="rounded-lg bg-gray-100 hover:bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 transition">
                            Batal
                        </button>
                        <button type="submit" class="rounded-lg bg-blue-600 hover:bg-blue-700 px-4 py-2 text-sm font-medium text-white shadow transition">
                            Kirim Review
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
