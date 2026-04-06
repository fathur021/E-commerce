<div>
  <div class="relative w-full overflow-hidden">
    <img 
      src="{{ asset('images/hero.png') }}" 
      alt="Hero"
      class="w-full h-auto max-h-screen object-cover object-top"
    >

    <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/30 to-transparent"></div>
    
    <!-- Teks utama di tengah -->
    <div class="absolute top-1/3 left-0 z-10 max-w-2xl -translate-y-1/2 p-8 text-white md:p-12">
      <h1 class="text-white text-5xl font-bold">Belanja Mudah, Cepat, dan Nyaman</h1>
      <p class="mt-4 text-white text-lg">
        Temukan berbagai produk pilihan dengan harga terbaik, proses checkout yang praktis,
        dan pengalaman belanja online yang lebih menyenangkan setiap hari.
      </p>
    </div>
    
    <!-- Grid di bagian bawah -->
    <div class="absolute bottom-10 left-0 z-10 w-full p-8 md:p-12">
      <div class="mx-auto max-w-6xl grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-xl bg-white/20 p-4 backdrop-blur-sm">
          <h2 class="font-semibold text-white">Produk Terlaris</h2>
          <p class="text-sm text-white/90">Lihat koleksi produk favorit yang paling banyak diminati pelanggan.</p>
        </div>

        <div class="rounded-xl bg-white/20 p-4 backdrop-blur-sm">
          <h2 class="font-semibold text-white">Promo Menarik</h2>
          <p class="text-sm text-white/90">Nikmati diskon spesial dan penawaran terbaik untuk belanja hari ini.</p>
        </div>

        <div class="rounded-xl bg-white/20 p-4 backdrop-blur-sm">
          <h2 class="font-semibold text-white">Pengiriman Cepat</h2>
          <p class="text-sm text-white/90">Pesanan diproses dengan cepat agar produk sampai tepat waktu.</p>
        </div>
      </div>
    </div>
  </div>
  <div class="mx-auto flex max-w-6xl items-center gap-4 px-8 py-10 md:px-12">
    <div class="h-px flex-1 bg-gray-300"></div>
    <span class="text-sm font-semibold uppercase tracking-[0.3em] text-gray-700">
        Barang Baru
    </span>
    <div class="h-px flex-1 bg-gray-300"></div>
  </div>

  

  <!-- Gambar Barang Baru -->
  <div class="flex flex-wrap justify-center gap-4 px-4">
    @forelse ($products as $product)
      <div class="w-full max-w-sm bg-neutral-primary-soft p-6 border border-default rounded-base shadow-xs">
        <a href="#">
          @if ($product->image)
            <img
              class="rounded-base mb-6 h-64 w-full object-cover"
              src="{{ asset('storage/' . $product->image) }}"
              alt="{{ $product->name }}"
            />
          @else
            <div class="rounded-base mb-6 flex h-64 w-full items-center justify-center bg-gray-100 text-sm text-gray-500">
              Belum ada gambar
            </div>
          @endif
        </a>

        <div>
          <div class="mb-6 flex items-center justify-between space-x-3">
            <div class="flex items-center space-x-1 rtl:space-x-reverse">
              <svg class="w-5 h-5 text-fg-yellow" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M13.849 4.22c-.684-1.626-3.014-1.626-3.698 0L8.397 8.387l-4.552.361c-1.775.14-2.495 2.331-1.142 3.477l3.468 2.937-1.06 4.392c-.413 1.713 1.472 3.067 2.992 2.149L12 19.35l3.897 2.354c1.52.918 3.405-.436 2.992-2.15l-1.06-4.39 3.468-2.938c1.353-1.146.633-3.336-1.142-3.477l-4.552-.36-1.754-4.17Z"/></svg>
              <svg class="w-5 h-5 text-fg-yellow" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M13.849 4.22c-.684-1.626-3.014-1.626-3.698 0L8.397 8.387l-4.552.361c-1.775.14-2.495 2.331-1.142 3.477l3.468 2.937-1.06 4.392c-.413 1.713 1.472 3.067 2.992 2.149L12 19.35l3.897 2.354c1.52.918 3.405-.436 2.992-2.15l-1.06-4.39 3.468-2.938c1.353-1.146.633-3.336-1.142-3.477l-4.552-.36-1.754-4.17Z"/></svg>
              <svg class="w-5 h-5 text-fg-yellow" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M13.849 4.22c-.684-1.626-3.014-1.626-3.698 0L8.397 8.387l-4.552.361c-1.775.14-2.495 2.331-1.142 3.477l3.468 2.937-1.06 4.392c-.413 1.713 1.472 3.067 2.992 2.149L12 19.35l3.897 2.354c1.52.918 3.405-.436 2.992-2.15l-1.06-4.39 3.468-2.938c1.353-1.146.633-3.336-1.142-3.477l-4.552-.36-1.754-4.17Z"/></svg>
              <svg class="w-5 h-5 text-fg-yellow" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M13.849 4.22c-.684-1.626-3.014-1.626-3.698 0L8.397 8.387l-4.552.361c-1.775.14-2.495 2.331-1.142 3.477l3.468 2.937-1.06 4.392c-.413 1.713 1.472 3.067 2.992 2.149L12 19.35l3.897 2.354c1.52.918 3.405-.436 2.992-2.15l-1.06-4.39 3.468-2.938c1.353-1.146.633-3.336-1.142-3.477l-4.552-.36-1.754-4.17Z"/></svg>
              <svg class="w-5 h-5 text-fg-yellow" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M13.849 4.22c-.684-1.626-3.014-1.626-3.698 0L8.397 8.387l-4.552.361c-1.775.14-2.495 2.331-1.142 3.477l3.468 2.937-1.06 4.392c-.413 1.713 1.472 3.067 2.992 2.149L12 19.35l3.897 2.354c1.52.918 3.405-.436 2.992-2.15l-1.06-4.39 3.468-2.938c1.353-1.146.633-3.336-1.142-3.477l-4.552-.36-1.754-4.17Z"/></svg>
            </div>

            <span class="bg-brand-softer border border-brand-subtle text-fg-brand-strong text-xs font-medium px-1.5 py-0.5 rounded-sm">
              {{ $product->category->name ?? 'Tanpa Kategori' }}
            </span>
          </div>

          <a href="#">
            <h5 class="min-h-[56px] text-xl text-heading font-semibold tracking-tight">
              {{ $product->name }}
            </h5>
          </a>

          <p class="mt-2 min-h-[40px] text-sm text-gray-500">
            {{ $product->description ?: 'Produk terbaru dari toko kami.' }}
          </p>

          <div class="mt-6 flex items-center justify-between">
            <div>
              <span class="text-3xl font-extrabold text-heading">
                Rp {{ number_format($product->price, 0, ',', '.') }}
              </span>
              <p class="mt-1 text-xs text-gray-400">
                {{ $product->created_at?->format('d M Y') }} • Stok: {{ $product->stock }}
              </p>
            </div>

            <button
            type="button"
            wire:click="addToCart({{ $product->id }})"
            x-on:click="$el.blur()"
            class="inline-flex items-center rounded-base border border-transparent bg-black px-3 py-2 text-sm font-medium leading-5 text-white shadow-xs outline-none transition hover:bg-gray-800 focus-visible:ring-2 focus-visible:ring-gray-400 disabled:opacity-60"
            >
              <svg class="w-4 h-4 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312"/></svg>
              Tambah ke Cart
            </button>
          </div>
        </div>
      </div>
    @empty
      <div class="w-full rounded-base border border-dashed border-gray-300 bg-gray-50 p-10 text-center text-gray-500">
        Belum ada produk untuk ditampilkan.
      </div>
    @endforelse
  </div>

<div class="max-w-6xl mx-auto py-10 px-4">
    
    <div class="mx-auto flex max-w-6xl items-center gap-4 px-8 py-10 md:px-12">
    <div class="h-px flex-1 bg-gray-300"></div>
    <span class="text-sm font-semibold uppercase tracking-[0.3em] text-gray-700">
        Testimoni Pelanggan
    </span>
    <div class="h-px flex-1 bg-gray-300"></div>
  </div>

    <div class="grid md:grid-cols-3 gap-6">

        <!-- Card -->
        <div class="bg-white p-6 rounded-xl shadow">
            <p class="text-gray-600 mb-4">
                "Produknya bagus banget, pengiriman cepat!"
            </p>
            <div class="flex items-center gap-3">
                <img src="https://i.pravatar.cc/40" class="w-10 h-10 rounded-full">
                <div>
                    <h4 class="font-semibold">Andi</h4>
                    <span class="text-sm text-gray-400">Customer</span>
                </div>
            </div>
        </div>

        <!-- Card -->
        <div class="bg-white p-6 rounded-xl shadow">
            <p class="text-gray-600 mb-4">
                "Harga murah tapi kualitas mantap 🔥"
            </p>
            <div class="flex items-center gap-3">
                <img src="https://i.pravatar.cc/41" class="w-10 h-10 rounded-full">
                <div>
                    <h4 class="font-semibold">Budi</h4>
                    <span class="text-sm text-gray-400">Customer</span>
                </div>
            </div>
        </div>

        <!-- Card -->
        <div class="bg-white p-6 rounded-xl shadow">
            <p class="text-gray-600 mb-4">
                "Recommended banget, bakal beli lagi!"
            </p>
            <div class="flex items-center gap-3">
                <img src="https://i.pravatar.cc/42" class="w-10 h-10 rounded-full">
                <div>
                    <h4 class="font-semibold">Siti</h4>
                    <span class="text-sm text-gray-400">Customer</span>
                </div>
            </div>
        </div>

    </div>

</div>
</div>
