<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
  body {
    font-family: Arial, sans-serif;
    background: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
  }
  .login-container {
    background: #f9f9f9;
    padding: 40px 30px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    width: 350px;
    text-align: center;
  }
  .login-container h2 {
    color: #2ca58d;
    margin-bottom: 20px;
  }
  .input-group {
    position: relative;
    margin: 10px 0;
  }
  .input-group input {
    width: 100%;
    padding: 10px 12px 10px 35px; /* مساحة لليمين من الأيقونة */
    border: 1px solid #ccc;
    border-radius: 10px;
    font-size: 14px;
    box-sizing: border-box;
  }
  .input-group i {
    position: absolute;
    top: 50%;
    left: 10px; /* جهة اليسار */
    transform: translateY(-50%);
    color: #2ca58d;
    font-size: 16px;
  }
  .remember {
    display: flex;
    align-items: center;
    gap: 5px;
    margin: 10px 0;
    font-size: 14px;
    color: #555;
  }
  .remember input[type="checkbox"] {
    width: 14px;
    height: 14px;
    cursor: pointer;
  }
  .login-container button {
    width: 100%;
    padding: 12px;
    background: #2ca58d;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
  }
  .login-container button:hover {
    background: #27a17b;
  }
  .login-container a.signup {
    display: block;
    margin-top: 15px;
    color: #2ca58d;
    text-decoration: none;
    font-size: 14px;
  }
  .login-container a.signup:hover {
    text-decoration: underline;
  }
</style>
</head>
<body>

<div class="login-container">
  <h2>Login</h2>

  <div class="input-group">
    <i class="fa fa-user"></i>
    <input type="text" placeholder="Username or Email">
  </div>

  <div class="input-group">
    <i class="fa fa-lock"></i>
    <input type="password" placeholder="Password">
  </div>

  <div class="remember">
    <input type="checkbox" id="remember">
    <label for="remember">Remember me</label>
  </div>

  <button>Login</button>

<a href="{{ route('login') }}">Login</a>
</div>

</body>
</html>
