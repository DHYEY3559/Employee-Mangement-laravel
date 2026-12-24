<x-layout>
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Admin dashboard</p>
                <h1 class="mt-1 text-2xl font-bold text-slate-900">Employee Management</h1>
            </div>

            <a href="{{ route('register') }}"
                class="inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                <span class="text-lg leading-none">+</span>
                Register employee
            </a>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">Total employees</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $employees->count() }}</p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">Active employees</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">
                    {{ $employees->where('employment_status', 'active')->count() }}
                </p>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-sm text-slate-500">Showing profiles</p>
                <p class="mt-2 text-3xl font-bold text-slate-900">{{ $employees->count() }}</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
            <div class="flex flex-col gap-3 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-slate-900">Employees</h2>
                    <p class="mt-1 text-sm text-slate-500">Employee profiles and basic work details</p>
                </div>

                <div class="relative w-full sm:w-64">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                        <i data-lucide="search" class="size-4"></i>
                    </span>
                    <input id="employee-search" type="search" placeholder="Search employees"
                        class="h-10 w-full rounded-lg border border-slate-300 bg-white pl-9 pr-3 text-sm text-slate-900 outline-none placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Employee</th>
                            <th class="px-5 py-3">Employee code</th>
                            <th class="px-5 py-3">Position</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Profile</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($employees as $employee)
                            @php
                                $initials = collect(preg_split('/\s+/', trim($employee->name ?? '')))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                    ->implode('');
                            @endphp
                            <tr class="employee-row hover:bg-slate-50/70"
                                data-search="{{ strtolower($employee->name.' '.$employee->email.' '.$employee->position.' '.$employee->employee_code) }}">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-700">
                                            {{ $initials ?: 'E' }}
                                        </div>
                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $employee->name }}</p>
                                            <p class="mt-0.5 text-sm text-slate-500">{{ $employee->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-600">
                                    {{ $employee->employee_code ?? '-' }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-slate-700">
                                    {{ $employee->position ?? '-' }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                        {{ is_object($employee->employment_status) ? $employee->employment_status->value : ($employee->employment_status ?: 'Active') }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('employees.show', $employee->id) }}"
                                        class="inline-flex items-center gap-1 rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-100">
                                        View
                                        <i data-lucide="chevron-right" class="size-3.5"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center">
                                    <p class="font-medium text-slate-700">No employees found</p>
                                    <p class="mt-1 text-sm text-slate-500">Registered employees will appear here.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('employee-search')?.addEventListener('input', (event) => {
            const query = event.target.value.toLowerCase();
            document.querySelectorAll('.employee-row').forEach((row) => {
                row.hidden = !row.dataset.search.includes(query);
            });
        });
    </script>
</x-layout>