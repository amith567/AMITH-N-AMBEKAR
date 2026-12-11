<?php
require_once 'db.php';

$id = $_GET['id'] ?? '';
$article = get_news_by_id($id);

if (!$article) {
    render_header("Article Not Found");
    echo '<div class="alert alert-danger text-center my-5">
            <h4>Article Not Found</h4>
            <p>The requested news article does not exist or has been removed.</p>
            <a href="index.php" class="btn btn-dark">Return to Home</a>
          </div>';
    render_footer();
    exit;
}

render_header($article['title']);
?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item"><a href="index.php" class="text-dark">Home</a></li>
                <li class="breadcrumb-item active"><?php echo e($article['category']); ?></li>
            </ol>
        </nav>

        <h1 class="display-5 fw-bold mb-3"><?php echo e($article['title']); ?></h1>
        
        <div class="d-flex align-items-center mb-4 text-muted border-bottom pb-3">
            <span class="badge badge-category me-3"><?php echo e($article['category']); ?></span>
            <span>Published on <?php echo e($article['date']); ?></span>
        </div>

        <?php if (!empty($article['image'])): ?>
            <div class="mb-4 text-center">
                <img src="<?php echo e($article['image']); ?>" class="img-fluid rounded article-img" alt="<?php echo e($article['title']); ?>" onerror="this.src='https://via.placeholder.com/800x400?text=NewsImage';">
            </div>
        <?php endif; ?>

        <div class="fs-5 leading-relaxed text-dark mb-5" style="line-height: 1.8;">
            <p class="fw-medium text-secondary border-start border-3 border-dark ps-3 mb-4 fs-4"><?php echo e($article['summary']); ?></p>
            <div style="white-space: pre-line;"><?php echo e($article['content']); ?></div>
        </div>

        <div class="border-top pt-4">
            <a href="index.php" class="btn btn-outline-dark">&larr; Back to All News</a>
        </div>
    </div>
</div>

<?php render_footer(); ?>
