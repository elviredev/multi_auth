<a href="{{ route('admin_dashboard') }}">Dashboard</a> |
<a href="{{ route('admin_profile') }}">Profile</a> |

<form action="{{ route('admin_logout') }}" method="POST" style="display: inline;">
  @csrf
  <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;">Logout</button>
</form>


<h2>Admin Dashboard</h2>

@if(session('success'))
  {{ session('success') }}
@endif

<p>
  Hello {{ Auth::guard('admin')->user()->name }}! Welcome to the dashboard.
</p>


