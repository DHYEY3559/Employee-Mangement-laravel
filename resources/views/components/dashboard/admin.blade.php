<x-layout>
    <div class="container">
        <h1 class="text-2xl font-bold mb-4">Employee Dashboard</h1>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ( $employees as $employee )
                <div class="bg-white rounded-lg shadow p-4">
                    <h2 class="text-lg font-semibold">{{ $employee->name }}</h2>
                    <p>Email: {{ $employee->email }}</p>
                    <p>Phone: {{ $employee->phone }}</p>
                    <p>Department: {{ $employee->department }}</p>
                </div>
                
            @endforeach
        </div>
</x-layout>