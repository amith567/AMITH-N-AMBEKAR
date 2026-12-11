<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('NEWS_FILE', __DIR__ . '/news.json');
define('USERS_FILE', __DIR__ . '/users.txt');
define('UPLOAD_DIR', __DIR__ . '/images/');

function get_all_news() {
    if (!file_exists(NEWS_FILE)) {
        return [];
    }
    $content = file_get_contents(NEWS_FILE);
    $data = json_decode($content, true);
    return is_array($data) ? $data : [];
}

function save_all_news($news) {
    file_put_contents(NEWS_FILE, json_encode($news, JSON_PRETTY_PRINT));
}

function get_news_by_id($id) {
    $news = get_all_news();
    foreach ($news as $item) {
        if ($item['id'] === $id) {
            return $item;
        }
    }
    return null;
}

function generate_news_id() {
    return 'news_' . time() . '_' . rand(1000, 9999);
}

function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

function is_admin_logged_in() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function require_admin() {
    if (!is_admin_logged_in()) {
        header('Location: admin_login.php');
        exit;
    }
}

function handle_image_upload($file_input_name, $existing_image = '') {
    if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES[$file_input_name]['tmp_name'];
        $name = basename($_FILES[$file_input_name]['name']);
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($ext, $allowed)) {
            $new_filename = 'img_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
            if (move_uploaded_file($tmp_name, UPLOAD_DIR . $new_filename)) {
                return 'images/' . $new_filename;
            }
        }
    }
    return $existing_image;
}

function render_header($title = "NewsTech") {
    $is_admin = is_admin_logged_in();
    $user_logged_in = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
    $username = $user_logged_in ? $_SESSION['username'] : ($is_admin ? 'Admin' : '');
    
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . e($title) . ' - NewsTech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; color: #212529; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; display: flex; flex-direction: column; min-height: 100vh; }
        .main-container { flex: 1; }
        .navbar-dark { background-color: #000000 !important; }
        .btn-dark { background-color: #000000; border-color: #000000; }
        .btn-dark:hover { background-color: #333333; border-color: #333333; }
        .card-img-top { height: 200px; object-fit: cover; }
        .article-img { max-height: 450px; object-fit: cover; width: 100%; }
        .footer { background-color: #000000; color: #ffffff; padding: 20px 0; margin-top: auto; }
        .badge-category { background-color: #212529; font-size: 0.8rem; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3 text-uppercase tracking-wider" href="index.php">NEWS<span class="text-secondary">TECH</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                ' . ($is_admin ? '<li class="nav-item"><a class="nav-link fw-semibold text-warning" href="admin.php">Admin Dashboard</a></li>' : '') . '
            </ul>
            <ul class="navbar-nav ms-auto">';
            if ($user_logged_in || $is_admin) {
                echo '<li class="nav-item"><span class="nav-link text-light me-2">Welcome, <strong>' . e($username) . '</strong></span></li>';
                echo '<li class="nav-item"><a class="btn btn-outline-light btn-sm mt-1" href="logout.php">Logout</a></li>';
            } else {
                echo '<li class="nav-item me-2"><a class="btn btn-outline-light btn-sm mt-1" href="login.php">User Login</a></li>';
                echo '<li class="nav-item me-2"><a class="btn btn-light btn-sm mt-1" href="signup.php">Sign Up</a></li>';
                echo '<li class="nav-item"><a class="btn btn-secondary btn-sm mt-1" href="admin_login.php">Admin Login</a></li>';
            }
    echo '  </ul>
        </div>
    </div>
</nav>
<div class="container main-container">';
}

function render_footer() {
    echo '</div>
<footer class="footer mt-5">
    <div class="container text-center">
        <p class="mb-1">&copy; ' . date('Y') . ' NewsTech Portal. All rights reserved.</p>
        <small class="text-secondary">Delivering fast, objective, and technology-driven journalism worldwide.</small>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>';
}
?>
