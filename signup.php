<?php
require_once 'db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters long.';
    } else {
        $user_exists = false;
        if (file_exists(USERS_FILE)) {
            $lines = file(USERS_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $parts = explode(':', $line);
                if (count($parts) >= 2 && strtolower($parts[0]) === strtolower($username)) {
                    $user_exists = true;
                    break;
                }
            }
        }

        if ($user_exists) {
            $error = 'Username already exists. Please choose a different one.';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $user_entry = $username . ':' . $hashed . PHP_EOL;
            file_put_contents(USERS_FILE, $user_entry, FILE_APPEND | LOCK_EX);
            $success = 'Account created successfully! You can now <a href="login.php">Login</a>.';
        }
    }
}

render_header("User Registration");
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h3 class="card-title fw-bold text-center mb-4">Create Account</h3>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo e($error); ?></div>
                <?php endif; ?>
                
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php else: ?>
                    <form action="signup.php" method="POST">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required minlength="3">
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required minlength="4">
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 py-2 mt-2">Sign Up</button>
                    </form>
                    <div class="text-center mt-3">
                        <small>Already have an account? <a href="login.php" class="text-dark fw-bold">Login here</a></small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php render_footer(); ?>
