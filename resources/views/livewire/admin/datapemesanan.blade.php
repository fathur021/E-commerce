<div>
    <div class="w-full mx-auto bg-white shadow-md rounded-xl p-6">
        <div class="flex justify-between px-4 py-3">
            <h1 class="text-2xl font-bold text-gray-700">Data Pemesanan</h1>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full table-auto">
                <thead>
                    <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">ID</th>
                        <th class="py-3 px-6 text-left">Pelanggan</th>
                        <th class="py-3 px-6 text-center">Jumlah Item</th>
                        <th class="py-3 px-6 text-right">Total Harga</th>
                        <th class="py-3 px-6 text-center">Status</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                        <th class="py-3 px-6 text-left">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="text-black text-sm">
                    @forelse ($orders as $order)
                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                        <td class="py-3 px-6 text-left font-medium">#{{ $order->id }}</td>
                        <td class="py-3 px-6 text-left">{{ $order->user->name ?? '-' }}</td>
                        <td class="py-3 px-6 text-center">{{ $order->items->count() }} produk</td>
                        <td class="py-3 px-6 text-right font-semibold">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-6 text-center">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold bg-yellow-100 text-yellow-700">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>
                            @if ($order->status === 'pending')
                            <div class="flex justify-center gap-2">
                                <button wire:click="setujui({{ $order->id }})"
                                class="bg-green-500 px-2 py-1 rounded-lg text-white hover:bg-green-600">setujui</button>
                                <button wire:click="tolak({{ $order->id }})"
                                class="bg-red-500 px-2 py-1 rounded-lg text-white hover:bg-red-600">tolak</button>
                            </div>
                            @else
                                <span class="text-gray-400 text-xs">Sudah diproses</span>
                            @endif
                        </td>

                        <td class="py-3 px-6 text-left text-gray-500">
                            {{ $order->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-6 px-6 text-center text-gray-500">
                            Belum ada data pemesanan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
