<h1>Dashboard Owner</h1>
<p>Selamat datang, {{ auth()->user()->nama }}.</p>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>