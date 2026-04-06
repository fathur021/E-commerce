<header class="sticky top-0 z-20 border-b border-gray-200 bg-white/95 backdrop-blur">
    <div class="flex items-center justify-between px-6 py-4">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.25em] text-gray-500">
                Admin Panel
            </p>
            <h1 class="mt-1 text-2xl font-bold text-gray-900">
                {{ \Illuminate\Support\Str::headline(str_replace('.', ' ', request()->route()?->getName() ?? 'admin dashboard')) }}
            </h1>
        </div>

        <div class="flex items-center gap-3">
            <a
                href="{{ route('user.dashboard') }}"
                class="hidden rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 transition hover:border-gray-300 hover:text-gray-900 md:inline-flex"
            >
                Lihat Toko
            </a>

            <a
                href="{{ route('profile') }}"
                class="flex items-center gap-3 rounded-xl border border-gray-200 bg-white px-3 py-2 shadow-sm transition hover:border-gray-300"
            >
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-900 text-sm font-bold text-white">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>

                <div class="hidden text-left md:block">
                    <p class="text-sm font-semibold text-gray-900">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-gray-500">
                        {{ auth()->user()->email }}
                    </p>
                </div>
            </a>
        </div>
    </div>
</header>
