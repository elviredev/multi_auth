<a href="{{ route('home') }}">Home</a> |
<a href="{{ route('about') }}">About</a> |
<a href="{{ route('login') }}">Login</a> |
<a href="{{ route('register') }}">Register</a>


<h1>User Forget Password Page</h1>

<form action="" method="post">
  <table>
    <tr>
      <td>Email: </td>
      <td><input type="text" name="email" placeholder="Email"></td>
    </tr>
    <tr>
      <td></td>
      <td>
        <button type="submit">Submit</button>
        <div><a href="{{ route('login') }}">Back to login page</a></div>
      </td>
    </tr>
  </table>
</form>


