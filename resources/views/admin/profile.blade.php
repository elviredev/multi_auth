<a href="{{ route('admin_dashboard') }}">Dashboard</a> |
<a href="{{ route('admin_profile') }}">Profile</a> |

<form action="{{ route('admin_logout') }}" method="POST" style="display: inline;">
  @csrf
  <button type="submit" style="background: none; border: none; padding: 0; cursor: pointer;">Logout</button>
</form>


<h2>Admin Profile</h2>

@if($errors->any())
  @foreach ($errors->all() as $error)
    {{ $error }}<br>
  @endforeach
@endif

@if(session('success'))
  {{ session('success') }}
@endif

@if(session('error'))
  {{ session('error') }}
@endif

<form
  action="{{ route('admin_profile_update') }}"
  method="POST"
  enctype="multipart/form-data"
>
  @csrf

  <table>
    <tr>
      <td>Existing Photo: </td>
      <td>
        @if(Auth::guard('admin')->user()->photo)
          <img
            src="{{ asset('uploads/admin/'.Auth::guard('admin')->user()->photo) }}"
            alt="avatar"
            style="width: 100px;"
          >
        @else
          No photo found!
        @endif
      </td>
    </tr>
    <tr>
      <td>Change Photo: </td>
      <td>
        <input type="file" name="photo">
      </td>
    </tr>
    <tr>
      <td>Name: </td>
      <td>
        <input
          type="text"
          name="name"
          value="{{ Auth::guard('admin')->user()->name }}"
        >
      </td>
    </tr>
    <tr>
      <td>Email: </td>
      <td>
        <input
          type="text"
          name="email"
          value="{{ Auth::guard('admin')->user()->email }}"
        >
      </td>
    </tr>
    <tr>
      <td>Password: </td>
      <td><input type="password" name="password"></td>
    </tr>
    <tr>
      <td>Confirm Password: </td>
      <td><input type="password" name="confirm_password"></td>
    </tr>
    <tr>
      <td></td>
      <td>
        <button type="submit">Update Profile</button>
      </td>
    </tr>
  </table>
</form>
