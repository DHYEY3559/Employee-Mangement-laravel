<x-layout>
    <div class="container">
        <h1 class="text-2xl font-bold mb-4">admin dashboard</h1>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <!-- Register Employee -->
            <form>
                <a href="{{ route('register') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Register Employee
                </a>
            </form>
        </div>
</x-layout>