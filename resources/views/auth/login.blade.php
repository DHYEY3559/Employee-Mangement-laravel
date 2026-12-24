<x-layout>
    <div class="mx-auto max-w-md py-8 sm:py-16">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="text-center">
                <div class="mx-auto flex size-12 items-center justify-center rounded-xl bg-blue-600 text-white">
                    <i data-lucide="lock-keyhole" class="size-6"></i>
                </div>
                <h1 class="mt-4 text-2xl font-bold text-slate-900">Welcome back</h1>
                <p class="mt-1 text-sm text-slate-500">Sign in to your employee account</p>
            </div>

            <form action="{{ route('login.store') }}" method="post" class="mt-7 space-y-5">
                @csrf

                <div class="space-y-2">
                    <label for="email" class="text-sm font-medium text-slate-700">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                        class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                </div>

                <div class="space-y-2">
                    <label for="password" class="text-sm font-medium text-slate-700">Password</label>
                    <input id="password" name="password" type="password" required
                        class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                </div>

                @error('email')
                    <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
                        {{ $message }}
                    </div>
                @enderror

                <button type="submit"
                    class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-blue-600 text-sm font-semibold text-white hover:bg-blue-700">
                    Sign in
                    <i data-lucide="arrow-right" class="size-4"></i>
                </button>
            </form>
        </div>
    </div>
</x-layout>