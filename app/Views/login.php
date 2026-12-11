
<!DOCTYPE html>
<html>
<head>
    <title>NewsTech Login</title>
    <style>
        body {
            font-family: Arial;
            background: #14213d;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login {
            background: white;
            padding: 35px;
            width: 320px;
            border-radius: 12px;
            text-align: center;
        }
        input {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
        }
        button {
            background: #e63946;
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
<div class="login">
    <h1>NewsTech</h1>
    <h2>Login</h2>
    <form>
        <input type="email" placeholder="Email Address" required>
        <input type="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="#">Sign Up</a></p>
</div>
</body>
</html>
