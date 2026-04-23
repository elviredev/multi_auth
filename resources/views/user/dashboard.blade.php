<h2>User Dashboard</h2>

@if(session('success'))
  {{ session('success') }}
@endif

<form action="{{ route('logout') }}" method="POST">
  @csrf
  <button type="submit">Logout</button>
</form>