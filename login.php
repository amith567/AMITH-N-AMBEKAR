<?php
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $authenticated = false;
        if (file_exists(USERS_FILE)) {
            $lines = file(USERS_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $parts = explode(':', $line, 2);
                if (count($parts) === 2) {
                    list($stored_user, $stored_hash) = $parts;
                    if (strtolower($stored_user) === strtolower($username) && password_verify($password, $stored_hash)) {
                        $authenticated = true;
                        $_SESSION['user_logged_in'] = true;
                        $_SESSION['username'] = $stored_user;
                        break;
                    }
                }
            }
        }

        if ($authenticated) {
            header('Location: index.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}

render_header("User Login");
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h3 class="card-title fw-bold text-center mb-4">User Login</h3>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo e($error); ?></div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-2 mt-2">Log In</button>
                </form>
                <div class="text-center mt-3">
                    <small>Don't have an account? <a href="signup.php" class="text-dark fw-bold">Sign up here</a></small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php render_footer(); ?>
