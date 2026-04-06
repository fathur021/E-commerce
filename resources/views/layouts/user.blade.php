<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col bg-slate-50 font-sans text-gray-900 antialiased">
        <div class="fixed left-0 top-0 z-50 w-full border-b border-slate-200 bg-white/90 backdrop-blur">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 lg:px-8">
                <a wire:navigate href="{{ route('user.dashboard') }}" class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-400 via-cyan-400 to-blue-500 shadow-lg shadow-cyan-900/20">
                        <svg class="h-5 w-5 text-slate-950" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16.5 7.5V6a4.5 4.5 0 1 0-9 0v1.5" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.75 9.75h16.5l-1.2 8.4a2.25 2.25 0 0 1-2.23 1.93H7.18a2.25 2.25 0 0 1-2.23-1.93l-1.2-8.4Z" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-base font-bold text-slate-900">E-Commerce</p>
                        <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Shop</p>
                    </div>
                </a>

                <div class="flex w-full flex-wrap items-center gap-2 rounded-full border border-slate-200 bg-slate-50/90 p-1 text-sm text-slate-600 sm:w-auto">
                    {{-- 1. Dashboard --}}
                    <a
                        wire:navigate
                        href="{{ route('user.dashboard') }}"
                        class="inline-flex items-center gap-2 rounded-full px-4 py-2 transition {{ request()->routeIs('user.dashboard') ? 'bg-slate-900 text-white shadow-sm' : 'hover:bg-slate-100 hover:text-slate-900' }}"
                    >
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l9-8 9 8M5 10.5V20h14v-9.5" />
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    {{-- 2. Semua Produk --}}
                    <a
                        wire:navigate
                        href="{{ route('user.produk') }}"
                        class="inline-flex items-center gap-2 rounded-full px-4 py-2 transition {{ request()->routeIs('user.produk') ? 'bg-slate-900 text-white shadow-sm' : 'hover:bg-slate-100 hover:text-slate-900' }}"
                    >
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25a2.25 2.25 0 0 1-2.25-2.25v-2.25Z" />
                        </svg>
                        <span>Semua Produk</span>
                    </a>

                    {{-- 3. Keranjang --}}
                    <livewire:user.cart-badge />

                    {{-- 4. Pesanan --}}
                    <a
                        wire:navigate
                        href="{{ route('user.order') }}"
                        class="inline-flex items-center gap-2 rounded-full px-4 py-2 transition {{ request()->routeIs('user.order') ? 'bg-slate-900 text-white shadow-sm' : 'hover:bg-slate-100 hover:text-slate-900' }}"
                    >
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8.25 6.75h11.25M8.25 12h11.25M8.25 17.25h11.25" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.75 6.75h.008v.008H3.75V6.75Zm0 5.25h.008v.008H3.75V12Zm0 5.25h.008v.008H3.75v-.008Z" />
                        </svg>
                        <span>Pesanan</span>
                    </a>



                    <a
                        wire:navigate
                        href="{{ route('profile') }}"
                        class="inline-flex items-center gap-2 rounded-full px-4 py-2 transition {{ request()->routeIs('profile') ? 'bg-slate-900 text-white shadow-sm' : 'hover:bg-slate-100 hover:text-slate-900' }}"
                    >
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.5 20.25a8.25 8.25 0 0 1 15 0" />
                        </svg>
                        <span>Profile</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-red-600 transition hover:bg-red-50 hover:text-red-700"
                        >
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3-3h-9m9 0-3-3m3 3-3 3" />
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
       
        <main class="flex-1 pt-28 sm:pt-24">
            {{ $slot }}
        </main>

<footer class="mt-16 border-t border-white/10 bg-gray-950 text-gray-300 md:mt-20">
    <div class="mx-auto w-full max-w-screen-xl px-6 py-10 lg:py-12">
        <div class="md:flex md:justify-between">
          <div class="mb-8 md:mb-0">
              <a href="{{ route('user.dashboard') }}" wire:navigate class="flex items-center">
                  <div class="flex h-9 w-9 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-400 via-cyan-400 to-blue-500 me-3">
                      <svg class="h-5 w-5 text-slate-950" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16.5 7.5V6a4.5 4.5 0 1 0-9 0v1.5" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.75 9.75h16.5l-1.2 8.4a2.25 2.25 0 0 1-2.23 1.93H7.18a2.25 2.25 0 0 1-2.23-1.93l-1.2-8.4Z" />
                      </svg>
                  </div>
                  <span class="self-center whitespace-nowrap text-2xl font-semibold text-white">E-Commerce</span>
              </a>
              <p class="mt-4 max-w-sm text-sm leading-6 text-gray-400">
                  Temukan produk terbaik dengan harga terjangkau. Belanja mudah, cepat, dan aman hanya di toko kami.
              </p>
          </div>
          <div class="grid grid-cols-2 gap-8 sm:grid-cols-3 sm:gap-6">
              <div>
                  <h2 class="mb-6 text-sm font-semibold uppercase tracking-[0.2em] text-white">Belanja</h2>
                  <ul class="font-medium text-gray-400">
                      <li class="mb-4">
                          <a wire:navigate href="{{ route('user.dashboard') }}" class="transition hover:text-white hover:underline">Semua Produk</a>
                      </li>
                      <li>
                          <a wire:navigate href="{{ route('user.order') }}" class="transition hover:text-white hover:underline">Pesanan Saya</a>
                      </li>
                  </ul>
              </div>
              <div>
                  <h2 class="mb-6 text-sm font-semibold uppercase tracking-[0.2em] text-white">Layanan</h2>
                  <ul class="font-medium text-gray-400">
                      <li class="mb-4">
                          <a wire:navigate href="{{ route('user.cart') }}" class="transition hover:text-white hover:underline">Keranjang</a>
                      </li>
                      <li>
                          <a wire:navigate href="{{ route('profile') }}" class="transition hover:text-white hover:underline">Akun Saya</a>
                      </li>
                  </ul>
              </div>
              <div>
                  <h2 class="mb-6 text-sm font-semibold uppercase tracking-[0.2em] text-white">Informasi</h2>
                  <ul class="font-medium text-gray-400">
                      <li class="mb-4">
                          <a href="#" class="transition hover:text-white hover:underline">Kebijakan Privasi</a>
                      </li>
                      <li>
                          <a href="#" class="transition hover:text-white hover:underline">Syarat & Ketentuan</a>
                      </li>
                  </ul>
              </div>
          </div>
      </div>
      <hr class="my-6 border-white/10 sm:mx-auto lg:my-8" />
      <div class="sm:flex sm:items-center sm:justify-between">
          <span class="text-sm text-gray-400 sm:text-center">&copy; {{ date('Y') }} <a href="{{ route('user.dashboard') }}" wire:navigate class="transition hover:text-white hover:underline">E-Commerce</a>. All Rights Reserved.
          </span>
          <div class="mt-4 flex sm:mt-0 sm:justify-center">
            <a href="#" class="text-gray-400 transition hover:text-white">
                <svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M13.135 6H15V3h-1.865a4.147 4.147 0 0 0-4.142 4.142V9H7v3h2v9.938h3V12h2.021l.592-3H12V6.591A.6.6 0 0 1 12.592 6h.543Z" clip-rule="evenodd"/></svg>
                <span class="sr-only">Facebook</span>
            </a>
            <a href="#" class="ms-5 text-gray-400 transition hover:text-white">
                <svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12.006 2a9.847 9.847 0 0 0-6.484 2.44 10.32 10.32 0 0 0-3.393 6.17 10.48 10.48 0 0 0 1.317 6.955 10.045 10.045 0 0 0 5.4 4.418c.504.095.683-.223.683-.494 0-.245-.01-1.052-.014-1.908-2.78.62-3.366-1.21-3.366-1.21a2.711 2.711 0 0 0-1.11-1.5c-.907-.637.07-.621.07-.621.317.044.62.163.885.346.266.183.487.426.647.71.135.253.318.476.538.655a2.079 2.079 0 0 0 2.37.196c.045-.52.27-1.006.635-1.37-2.219-.259-4.554-1.138-4.554-5.07a4.022 4.022 0 0 1 1.031-2.75 3.77 3.77 0 0 1 .096-2.713s.839-.275 2.749 1.05a9.26 9.26 0 0 1 5.004 0c1.906-1.325 2.74-1.05 2.74-1.05.37.858.406 1.828.101 2.713a4.017 4.017 0 0 1 1.029 2.75c0 3.939-2.339 4.805-4.564 5.058a2.471 2.471 0 0 1 .679 1.897c0 1.372-.012 2.477-.012 2.814 0 .272.18.592.687.492a10.05 10.05 0 0 0 5.388-4.421 10.473 10.473 0 0 0 1.313-6.948 10.32 10.32 0 0 0-3.39-6.165A9.847 9.847 0 0 0 12.007 2Z" clip-rule="evenodd"/></svg>
                <span class="sr-only">GitHub</span>
            </a>
            <a href="#" class="ms-5 text-gray-400 transition hover:text-white">
                <svg class="h-5 w-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24"><path d="M7.978 4a2.553 2.553 0 0 0-1.926.877C4.233 6.7 3.699 8.751 4.153 10.814c.44 1.995 1.778 3.893 3.456 5.572 1.68 1.679 3.577 3.018 5.57 3.459 2.062.456 4.115-.073 5.94-1.885a2.556 2.556 0 0 0 .001-3.861l-1.21-1.21a2.689 2.689 0 0 0-3.802 0l-.617.618a.806.806 0 0 1-1.14 0l-1.854-1.855a.807.807 0 0 1 0-1.14l.618-.62a2.692 2.692 0 0 0 0-3.803l-1.21-1.211A2.555 2.555 0 0 0 7.978 4Z"/></svg>
                <span class="sr-only">Hubungi Kami</span>
            </a>
          </div>
      </div>
    </div>
</footer>

    </body>

</html>
