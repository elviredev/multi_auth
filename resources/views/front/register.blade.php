<a href="{{ route('home') }}">Home</a> |
<a href="{{ route('about') }}">About</a> |
<a href="{{ route('login') }}">Login</a> |
<a href="{{ route('register') }}">Register</a>


<h1>Register Page</h1>

<form action="" method="post">
  <table>
    <tr>
      <td>Name: </td>
      <td><input type="text" name="name" placeholder="Name"></td>
    </tr>
    <tr>
      <td>Email: </td>
      <td><input type="text" name="email" placeholder="Email"></td>
    </tr>
    <tr>
      <td>Password: </td>
      <td><input type="password" name="password" placeholder="Password"></td>
    </tr>
    <tr>
      <td>Confirm Password: </td>
      <td><input type="password" name="confirm_password" placeholder="Confirm Password"></td>
    </tr>
    <tr>
      <td></td>
      <td>
        <button type="submit">Submit</button>
        <div><a href="{{ route('login') }}">Already have an account? Login Here</a></div>
      </td>
    </tr>
  </table>
</form>
