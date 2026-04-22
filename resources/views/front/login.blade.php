<a href="{{ route('home') }}">Home</a> |
<a href="{{ route('about') }}">About</a> |
<a href="{{ route('login') }}">Login</a> |
<a href="{{ route('register') }}">Register</a>


<h1>Login Page</h1>

<form action="" method="post">
  <table>
    <tr>
      <td>Email: </td>
      <td><input type="text" name="email" placeholder="Email"></td>
    </tr>
    <tr>
      <td>Password: </td>
      <td><input type="password" name="password" placeholder="Password"></td>
    </tr>
    <tr>
      <td></td>
      <td>
        <button type="submit">Login</button>
        <div><a href="{{ route('forget_password') }}">Forget Password?</a></div>
        <div><a href="{{ route('register') }}">New User? Register Here</a></div>
      </td>
    </tr>
  </table>
</form>
