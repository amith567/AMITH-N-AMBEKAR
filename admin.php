<?php
require_once 'db.php';
require_admin();

$news = get_all_news();
$total_articles = count($news);

render_header("Admin Dashboard");
?>

<div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
    <h2 class="fw-bold m-0">Admin Dashboard</h2>
    <a href="add_news.php" class="btn btn-dark">+ Add New Article</a>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-dark text-white shadow-sm border-0">
            <div class="card-body p-4">
                <h6 class="text-uppercase tracking-wider text-secondary">Total Published News</h6>
                <h1 class="display-4 fw-bold mb-0"><?php echo $total_articles; ?></h1>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Quick Management Actions</h5>
    </div>
    <div class="card-body">
        <div class="list-group">
            <a href="add_news.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3">
                <div>
                    <h6 class="mb-1 fw-bold">Publish New Article</h6>
                    <small class="text-muted">Create and upload new news stories with images and categories.</small>
                </div>
                <span class="btn btn-sm btn-dark">&rarr;</span>
            </a>
            <a href="manage_news.php" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3">
                <div>
                    <h6 class="mb-1 fw-bold">Manage Existing News</h6>
                    <small class="text-muted">View, update, edit content, replace images, or delete existing articles.</small>
                </div>
                <span class="btn btn-sm btn-dark">&rarr;</span>
            </a>
        </div>
    </div>
</div>

<?php render_footer(); ?>
