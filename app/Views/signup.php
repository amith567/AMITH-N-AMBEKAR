
<!DOCTYPE html>
<html>
<head>
    <title>NewsTech Sign Up</title>

    <style>
        body {
            font-family: Arial;
            background: #14213d;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .signup {
            background: white;
            padding: 35px;
            width: 350px;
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

<div class="signup">

    <h1>NewsTech</h1>
    <h2>Create Account</h2>

    <form>
        <input type="text"
               placeholder="Full Name" required>

        <input type="email"
               placeholder="Email Address" required>

        <input type="password"
               placeholder="Create Password" required>

        <input type="password"
               placeholder="Confirm Password" required>

        <button type="submit">Sign Up</button>
    </form>

    <p>
        Already have an account?
        <a href="<?= site_url('login') ?>">Login</a>
    </p>

</div>

</body>
</html>
