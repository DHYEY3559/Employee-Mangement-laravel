<nav class="border-border/80 bg-background/80 sticky top-0 z-40 border-b backdrop-blur-xl">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-6">
        </div>

        @guest
            <div class="flex items-center gap-3">
                <a href="/login" class="btn btn-ghost">Sign In</a>
                <a href="/register" class="btn">Register</a>
            </div>
        @endguest

        @auth
            <form action="/logout" method="post">
                @csrf
                <div class="flex items-center gap-3">
                    <button type="submit" class="btn btn-ghost">Log Out</button>
                </div>
            </form>
        @endauth
    </div>
</nav>
