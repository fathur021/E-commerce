<a
    wire:navigate
    href="{{ route('user.cart') }}"
    class="inline-flex items-center gap-2 rounded-full px-4 py-2 transition {{ request()->routeIs('user.cart') ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}"
>
    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 4h1.5L9 16m0 0h8m-8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm8 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8.5-3h9.25L19 7H7.312" />
    </svg>
    <span>Cart</span>
    @if ($cartCount > 0)
        <span class="min-w-5 rounded-full px-2 py-0.5 text-center text-xs font-bold {{ request()->routeIs('user.cart') ? 'bg-white/20 text-white' : 'bg-slate-900 text-white' }}">
            {{ $cartCount }}
        </span>
    @endif
</a>
