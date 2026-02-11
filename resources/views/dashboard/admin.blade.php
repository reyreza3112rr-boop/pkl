<h1>Dashboard Admin</h1>
<p>Halo {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
<a href="{{ route('logout') }}">Logout</a>