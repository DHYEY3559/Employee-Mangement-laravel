<x-layout>
    @php
        $name = $employee->user->name ?? 'Employee';
        $initials = collect(preg_split('/\s+/', trim($name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->implode('');
        $status = $employee->employment_status instanceof \BackedEnum
            ? $employee->employment_status->value
            : $employee->employment_status;
    @endphp

    <div class="space-y-6">
        <a href="{{ route('dashboard') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-slate-600 hover:text-slate-900">
            <i data-lucide="arrow-left" class="size-4"></i>
            Back to dashboard
        </a>

        <div class="overflow-hidden rounded-2xl border border-red-200 bg-white bg-linear-to-r from-blue-400 to-slate-600">
            <div class="h-28 "></div>
            <div class="px-6 pb-6 sm:px-8">
                <div class="-mt-12 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div class="flex items-end gap-4">
                        <div class="flex size-24 items-center justify-center rounded-2xl border-4 border-white bg-blue-50 text-2xl font-bold text-blue-700 shadow-sm">
                            {{ $initials ?: 'E' }}
                        </div>
                        <div class="pb-1">
                            <h1 class="text-2xl font-bold text-slate-900">{{ $name }}</h1>
                            <p class="mt-1 text-sm text-slate-900">{{ $employee->position ?? 'User' }}</p>
                        </div>
                    </div>

                    <span class="mb-1 inline-flex w-fit rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold capitalize text-emerald-700">
                        {{ str_replace('_', ' ', $status ?: 'Active') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
                <div class="flex items-center gap-3">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-blue-50 text-blue-700">
                        <i data-lucide="user" class="size-5"></i>
                    </span>
                    <h2 class="font-semibold text-slate-900">Personal information</h2>
                </div>

                <dl class="mt-6 grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm text-slate-500">Full name</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-slate-500">Email address</dt>
                        <dd class="mt-1 break-all font-medium text-slate-900">{{ $employee->user->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-slate-500">Phone number</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $employee->phone ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-slate-500">Address</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $employee->address ?: '-' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 sm:p-6">
                <div class="flex items-center gap-3">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-slate-100 text-slate-700">
                        <i data-lucide="briefcase" class="size-5"></i>
                    </span>
                    <h2 class="font-semibold text-slate-900">Employment information</h2>
                </div>

                <dl class="mt-6 grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm text-slate-500">Employee code</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $employee->employee_code }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-slate-500">Position</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $employee->position ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-slate-500">Joining date</dt>
                        <dd class="mt-1 font-medium text-slate-900">
                            {{ $employee->joining_date ? $employee->joining_date->format('d M Y') : '-' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-slate-500">Status</dt>
                        <dd class="mt-1 font-medium capitalize text-slate-900">{{ str_replace('_', ' ', $status ?: 'Active') }}</dd>
                    </div>
                </dl>
            </section>
        </div>
    </div>
</x-layout>
