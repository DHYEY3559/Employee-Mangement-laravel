<x-layout>
    <form action="{{ route('employees.update', $employee->id) }}" method="POST"
        class="mx-auto max-w-xl space-y-4 rounded-xl border border-slate-200 bg-white p-6">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-y-2">
            <label for="name" class="block text-sm font-medium">Name</label>
            <input id="name" name="name" type="text"
                value="{{ old('name', $employee->name) }}"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">

            <label for="email" class="block text-sm font-medium">Email</label>
            <input id="email" name="email" type="email"
                value="{{ old('email', $employee->email) }}"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">

            <label for="employee_code" class="block text-sm font-medium">Employee code</label>
            <input id="employee_code" name="employee_code" type="text"
                value="{{ old('employee_code', $employee->employee_code) }}"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
            
            <label for="phone" class="block text-sm font-medium">Phone</label>
            <input id="phone" name="phone" type="text"
                value="{{ old('phone', $employee->phone) }}"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">

            <label for="address" class="block text-sm font-medium">Address</label>
            <input id="address" name="address" type="text"
                value="{{ old('address', $employee->address) }}"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
            
            <label for="position" class="block text-sm font-medium">Position</label>
            <input id="position" name="position" type="text"
                value="{{ old('position', $employee->position) }}"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">

            <label for="employment_status" class="block text-sm font-medium">Employment Status</label>
            <select id="employment_status" name="employment_status"
                class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2">
                <option value="active" {{ old('employment_status', $employee->employment_status) === 'active' ? 'selected' : '' }}>Active</option>
                <option value="on_leave" {{ old('employment_status', $employee->employment_status) === 'on_leave' ? 'selected' : '' }}>On Leave</option>
                <option value="probation" {{ old('employment_status', $employee->employment_status) === 'probation' ? 'selected' : '' }}>Probation</option>
                <option value="terminated" {{ old('employment_status', $employee->employment_status) === 'terminated' ? 'selected' : '' }}>Terminated</option>
                <option value="inactive" {{ old('employment_status', $employee->employment_status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="flex gap-x-73 justify-center">
            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-white">
                Save changes
            </button>
            <a href="{{ route('dashboard') }}" class="flex ml-4 rounded-lg bg-gray-300 px-4 py-2 text-black justify-center items-center">
                Cancel
            </a>

        </div>
    </form>
</x-layout>