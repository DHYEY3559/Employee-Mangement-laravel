@php
    use App\Http\Enums\UserRole;
@endphp

<x-layout>
    <div class="mx-auto max-w-3xl">
        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-slate-200 px-6 py-5 dark:border-slate-800 sm:px-10">
                <div class="flex items-center gap-3">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-blue-600 text-white">
                        <i data-lucide="user-plus" class="size-5"></i>
                    </span>
                    <div>
                        <h1 class="font-semibold text-slate-900 dark:text-white">Register employee</h1>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Create an account and employee profile</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('register.store') }}" method="post">
                @csrf

                <div class="space-y-10 px-6 py-8 sm:px-10">
                    <section>
                        <div class="mb-5 text-center">
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Account details</h2>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Your sign-in information</p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div class="space-y-2 sm:col-span-2">
                                <label for="Fullname" class="block text-center text-sm font-medium text-slate-700 dark:text-slate-200">
                                    Full name
                                </label>
                                <input
                                    id="Fullname"
                                    name="Fullname"
                                    type="text"
                                    autocomplete="name"
                                    required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500"
                                >
                            </div>

                            <div class="space-y-2">
                                <label for="email" class="block text-center text-sm font-medium text-slate-700 dark:text-slate-200">
                                    Email address
                                </label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    autocomplete="email"
                                    required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500"
                                >
                            </div>

                            <div class="space-y-2">
                                <label for="role" class="block text-center text-sm font-medium text-slate-700 dark:text-slate-200">
                                    Role
                                </label>
                                <select
                                    id="role"
                                    name="role"
                                    required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                                >
                                    @foreach (UserRole::cases() as $userRole)
                                        <option value="{{ $userRole->value }}">{{ $userRole->label() }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-2">
                                <label for="password" class="block text-center text-sm font-medium text-slate-700 dark:text-slate-200">
                                    Password
                                </label>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    autocomplete="new-password"
                                    required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500"
                                >
                            </div>

                            <div class="space-y-2">
                                <label for="password_confirmation" class="block text-center text-sm font-medium text-slate-700 dark:text-slate-200">
                                    Confirm password
                                </label>
                                <input
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    autocomplete="new-password"
                                    required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500"
                                >
                            </div>
                        </div>
                    </section>

                    <section class="border-t border-slate-200 pt-8 dark:border-slate-800">
                        <div class="mb-5 text-center">
                            <h2 class="text-lg font-semibold text-slate-900 dark:text-white">Employee details</h2>
                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">A few details for your employee profile</p>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div class="space-y-2 sm:col-span-2">
                                <label for="address" class="block text-center text-sm font-medium text-slate-700 dark:text-slate-200">
                                    Address
                                </label>
                                <textarea
                                    id="address"
                                    name="address"
                                    rows="3"
                                    required
                                    class="w-full resize-y rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500"
                                ></textarea>
                            </div>

                            <div class="space-y-2">
                                <label for="phone" class="block text-center text-sm font-medium text-slate-700 dark:text-slate-200">
                                    Phone
                                </label>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="tel"
                                    autocomplete="tel"
                                    required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500"
                                >
                            </div>

                            <div class="space-y-2">
                                <label for="position" class="block text-center text-sm font-medium text-slate-700 dark:text-slate-200">
                                    Position
                                </label>
                                <input
                                    id="position"
                                    name="position"
                                    type="text"
                                    value="{{ old('position') }}"
                                    placeholder="Software Developer"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                                >
                            </div>

                            <div class="space-y-2">
                                <label for="joining_date" class="block text-center text-sm font-medium text-slate-700 dark:text-slate-200">
                                    Joining date
                                </label>
                                <input
                                    id="joining_date"
                                    name="joining_date"
                                    type="date"
                                    value="{{ old('joining_date') }}"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                                >
                            </div>

                            <div class="space-y-2">
                                <label for="employment_status" class="block text-center text-sm font-medium text-slate-700 dark:text-slate-200">
                                    Employment status
                                </label>
                                <select
                                    id="employment_status"
                                    name="employment_status"
                                    required
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none transition focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/15 dark:border-slate-700 dark:bg-slate-950 dark:text-white"
                                >
                                    @foreach (\App\Http\Enums\EmployeeStatus::cases() as $status)
                                        <option value="{{ $status->value }}">{{ $status->label() }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </section>
                </div>

                <footer class="border-t border-slate-200 bg-slate-50 px-6 py-6 dark:border-slate-800 dark:bg-slate-950/50 sm:px-10">
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-500/30"
                    >
                        Create account
                    </button>
                </footer>
            </form>
        </div>
    </div>
</x-layout>
