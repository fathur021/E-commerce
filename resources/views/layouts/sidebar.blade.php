<aside
    x-data="{ open: true }"
    :class="open ? 'w-64' : 'w-16'"
    class="flex min-h-screen flex-col bg-gray-800 text-white transition-all duration-300"
>
    <div class="flex items-center justify-between border-b border-gray-700 p-4">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 overflow-hidden">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-400 via-cyan-400 to-blue-500 shadow-lg shadow-cyan-900/30">
                <svg class="h-6 w-6 text-slate-950" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16.5 7.5V6a4.5 4.5 0 1 0-9 0v1.5" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3.75 9.75h16.5l-1.2 8.4a2.25 2.25 0 0 1-2.23 1.93H7.18a2.25 2.25 0 0 1-2.23-1.93l-1.2-8.4Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 13.5a.75.75 0 1 1 0 .001M14.25 13.5a.75.75 0 1 1 0 .001" />
                </svg>
            </div>

            <div x-show="open" class="min-w-0">
                <p class="truncate text-base font-bold text-white">E-Commerce</p>
                <p class="text-xs uppercase tracking-[0.2em] text-gray-400">Admin Panel</p>
            </div>
        </a>

        <button type="button" @click="open = !open" class="text-lg leading-none">
            =
        </button>
    </div>

    <nav class="flex-1 space-y-2 p-4">
        <a href="{{ route('admin.dashboard') }}" wire:navigate class="flex items-center gap-2 rounded px-3 py-2 hover:bg-gray-700">
            <svg class="h-5 w-5 shrink-0 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l9-8 9 8M5 10.5V20h14v-9.5" />
            </svg>
            <span x-show="open">Dashboard</span>
        </a>

        <a href="{{ route('admin.user') }}" class="flex items-center gap-2 rounded px-3 py-2 hover:bg-gray-700">
            <svg class="h-5 w-5 shrink-0 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 19a4 4 0 0 0-8 0M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm8 8a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75M4 19a4 4 0 0 1 3-3.87M8 3.13a4 4 0 0 0 0 7.75" />
            </svg>
            <span x-show="open">Users</span>
        </a>

        <a href="{{ route('admin.kategori') }}" wire:navigate class="flex items-center gap-2 rounded px-3 py-2 hover:bg-gray-700">
            <svg class="h-5 w-5 shrink-0 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7.5 7.5h.01M3.75 6.75v4.19c0 .6.24 1.17.66 1.59l6.81 6.81a2.25 2.25 0 0 0 3.18 0l4.94-4.94a2.25 2.25 0 0 0 0-3.18l-6.81-6.81a2.25 2.25 0 0 0-1.59-.66H6a2.25 2.25 0 0 0-2.25 2.25Z" />
            </svg>
            <span x-show="open">Kategori</span>
        </a>

        <a href="{{ route('admin.produk') }}" wire:navigate class="flex items-center gap-2 rounded px-3 py-2 hover:bg-gray-700">
            <svg class="h-5 w-5 shrink-0 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 7.5 12 3l9.75 4.5M4.5 8.54v7.92A2.25 2.25 0 0 0 5.8 18.5l5.08 2.31a2.25 2.25 0 0 0 1.86 0l5.08-2.31a2.25 2.25 0 0 0 1.3-2.04V8.54M9 12l3 1.5 3-1.5M12 4.5v9" />
            </svg>
            <span x-show="open">Produk</span>
        </a>

        <a href="{{ route('admin.datapemesanan') }}" wire:navigate class="flex items-center gap-2 rounded px-3 py-2 hover:bg-gray-700">
            <svg class="h-5 w-5 shrink-0 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 7.5 12 3l9.75 4.5M4.5 8.54v7.92A2.25 2.25 0 0 0 5.8 18.5l5.08 2.31a2.25 2.25 0 0 0 1.86 0l5.08-2.31a2.25 2.25 0 0 0 1.3-2.04V8.54M9 12l3 1.5 3-1.5M12 4.5v9" />
            </svg>
            <span x-show="open">Data Pemesanan  </span>
        </a>
    </nav>

    <div class="border-t border-gray-700 p-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                class="flex w-full items-center gap-2 rounded px-3 py-2 text-left transition hover:bg-gray-700"
            >
                <svg class="h-5 w-5 shrink-0 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m-7.5-3h11.5m0 0-3-3m3 3-3 3" />
                </svg>
                <span x-show="open">Logout</span>
            </button>
        </form>
    </div>
</aside>
