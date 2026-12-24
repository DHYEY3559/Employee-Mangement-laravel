<x-layout>
    @php
        $employee = $employees->first();
        $name = $employee->name ?? Auth::user()->name;
        $initials = collect(preg_split('/\s+/', trim($name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');
    @endphp

    <div class="space-y-6">
        <div>
            <p class="text-sm font-medium text-slate-500">Employee dashboard</p>
            <h1 class="mt-1 text-2xl font-bold text-slate-900">Welcome, {{ $name }}</h1>
        </div>

        @if ($employee)
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-[280px_1fr]">
                <div class="rounded-xl border border-slate-200 bg-white p-6 text-center">
                    <div class="mx-auto flex size-20 items-center justify-center rounded-full bg-blue-50 text-xl font-bold text-blue-700">
                        {{ $initials ?: 'E' }}
                    </div>
                    <h2 class="mt-4 font-semibold text-slate-900">{{ $name }}</h2>
                    <p class="mt-1 text-sm text-slate-500">{{ $employee->position ?? 'Employee' }}</p>
                    <span class="mt-4 inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                        {{ is_object($employee->employment_status) ? $employee->employment_status->value : ($employee->employment_status ?: 'Active') }}
                    </span>

                    <div class="mt-5 border-t border-slate-100 pt-5 text-left">
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Employee code</p>
                        <p class="mt-1 text-sm font-medium text-slate-800">{{ $employee->employee_code ?? '-' }}</p>
                    </div>

                    <a href="{{ route('employees.show', $employee->id) }}"
                        class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        <i data-lucide="user-round" class="size-4"></i>
                        View full profile
                    </a>
                </div>

                <div class="space-y-4">
                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <h2 class="font-semibold text-slate-900">Personal details</h2>
                        <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <p class="text-sm text-slate-500">Full name</p>
                                <p class="mt-1 font-medium text-slate-900">{{ $name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-slate-500">Email address</p>
                                <p class="mt-1 font-medium text-slate-900">{{ $employee->email }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-slate-500">Phone number</p>
                                <p class="mt-1 font-medium text-slate-900">{{ $employee->phone ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-slate-500">Address</p>
                                <p class="mt-1 font-medium text-slate-900">{{ $employee->address ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-white p-5">
                        <h2 class="font-semibold text-slate-900">Employment details</h2>
                        <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-3">
                            <div>
                                <p class="text-sm text-slate-500">Position</p>
                                <p class="mt-1 font-medium text-slate-900">{{ $employee->position ?? '-' }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-slate-500">Joining date</p>
                                <p class="mt-1 font-medium text-slate-900">
                                    {{ $employee->joining_date ? \Illuminate\Support\Carbon::parse($employee->joining_date)->format('d M Y') : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="rounded-xl border border-slate-200 bg-white px-6 py-12 text-center">
                <p class="font-medium text-slate-700">Employee profile not found</p>
                <p class="mt-1 text-sm text-slate-500">Your employee details will appear here once a profile is available.</p>
            </div>
        @endif
    </div>
</x-layout>