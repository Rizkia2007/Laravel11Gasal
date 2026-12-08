
@if (auth()->check())

    <p>
        Selamat datang,
        {{ auth()->user()->name }}

        ({{ auth()->user()->role }})
    </p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit">
            Logout
        </button>
    </form>

@endif
