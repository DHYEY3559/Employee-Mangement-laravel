<x-layout>

    <div>
        <form action="{{ route('login') }}" method="post">
            @csrf
            <label for="email">E-Mail</label>
            <input type="email" id="email" name="email" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>
    @error('email')
        <div class="alert alert-danger">
            {{ $message }}
        </div>
    @enderror

</x-layout>