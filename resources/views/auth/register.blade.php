<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - PURE for IT Solutions</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .signup-container {
      background: #fff;
      padding: 50px 40px;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
      width: 450px;
      text-align: center;
      position: relative;
      transition: all 0.3s ease;
    }

    .signup-container:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.2);
    }

    .signup-container h2 {
      color: #2ca58d;
      margin-bottom: 25px;
      font-size: 26px;
    }

    .signup-container .input-box {
      position: relative;
      margin-bottom: 20px;
    }

    .signup-container .input-box input {
      width: 100%;
      padding: 14px 15px 14px 45px;
      border: 1px solid #ccc;
      border-radius: 10px;
      outline: none;
      font-size: 15px;
      transition: all 0.3s ease;
    }

    .signup-container .input-box input:focus {
      border-color: #2ca58d;
      box-shadow: 0 0 5px rgba(44,165,141,0.5);
    }

    .signup-container .input-box i {
      position: absolute;
      left: 12px;
      top: 50%;
      transform: translateY(-50%);
      color: #2ca58d;
      font-size: 16px;
    }

    .signup-container button {
      width: 100%;
      padding: 14px;
      background: #2ca58d;
      border: none;
      border-radius: 10px;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .signup-container button:hover {
      background: #239974;
    }

    .signup-container .login-link {
      margin-top: 15px;
      display: block;
      font-size: 14px;
      color: #555;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .signup-container .login-link:hover {
      color: #2ca58d;
    }

  </style>
</head>
<body>

<div class="signup-container">
  <h2>Create Account</h2>

  <!-- الفورم هيبعت للراوت register.submit -->
  <form method="POST" action="{{ route('register.submit') }}">
    @csrf
    <div class="input-box">
      <i class="fa fa-user"></i>
      <input type="text" name="name" placeholder="Full Name" required>
    </div>

    <div class="input-box">
      <i class="fa fa-envelope"></i>
      <input type="email" name="email" placeholder="Email Address" required>
    </div>

    <div class="input-box">
      <i class="fa fa-lock"></i>
      <input type="password" name="password" placeholder="Password" required>
    </div>

    <div class="input-box">
      <i class="fa fa-lock"></i>
      <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
    </div>

    <button type="submit">Sign Up</button>
  </form>

  <!-- هنا غيرنا login.html إلى route('login') -->
  <a class="login-link" href="{{ route('login') }}">
    <i class="fa fa-arrow-left"></i> Already have an account? Login
  </a>
</div>

</body>
</html>
