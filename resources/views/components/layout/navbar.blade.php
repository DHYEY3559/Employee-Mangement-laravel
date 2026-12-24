<nav class="border-border/80 bg-background/80 sticky top-0 z-40 border-b backdrop-blur-xl">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        @auth
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <span class="flex size-9 items-center justify-center rounded-lg bg-blue-600 text-white">
                    <i data-lucide="users" class="size-5"></i>
                </span>
                <span>
                    <span class="block text-sm font-bold text-slate-900">HRMS</span>
                    <span class="block text-xs text-slate-500">Employee Portal</span>
                </span>
            </a>
        @else
            <a href="/" class="flex items-center gap-3">
                <span class="flex size-9 items-center justify-center rounded-lg bg-blue-600 text-white">
                    <i data-lucide="users" class="size-5"></i>
                </span>
                <span class="text-sm font-bold text-slate-900">HRMS</span>
            </a>
        @endauth

        @guest
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                    Sign in
                </a>
            </div>
        @endguest

        @auth
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <div class="flex items-center gap-3">
                    <span class="hidden text-sm text-slate-600 sm:block">{{ Auth::user()->name }}</span>
                    <button type="submit" class="inline-flex h-9 items-center gap-2 rounded-lg border border-slate-300 bg-white px-3 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        <i data-lucide="log-out" class="size-4"></i>
                        <span class="hidden sm:inline">Log out</span>
                    </button>
                </div>
            </form>
        @endauth
    </div>
</nav>
