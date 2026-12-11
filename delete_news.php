<?php
require_once 'db.php';
require_admin();

$id = $_GET['id'] ?? '';
$article = get_news_by_id($id);

if (!$article) {
    header('Location: manage_news.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $all_news = get_all_news();
    $updated_news = array_filter($all_news, function($item) use ($id) {
        return $item['id'] !== $id;
    });

    save_all_news(array_values($updated_news));
    header('Location: manage_news.php');
    exit;
}

render_header("Confirm Deletion");
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-danger text-white py-3">
                <h4 class="mb-0 fw-bold">Confirm Delete</h4>
            </div>
            <div class="card-body p-4 text-center">
                <p class="fs-5 mb-3">Are you sure you want to delete the following article?</p>
                <div class="alert alert-light border fw-bold text-dark fs-5 py-3">
                    "<?php echo e($article['title']); ?>"
                </div>
                <p class="text-muted small">This action cannot be undone.</p>

                <form action="delete_news.php?id=<?php echo e($id); ?>" method="POST" class="mt-4">
                    <button type="submit" class="btn btn-danger px-4 py-2 me-2">Yes, Delete Article</button>
                    <a href="manage_news.php" class="btn btn-outline-secondary px-4 py-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php render_footer(); ?>
