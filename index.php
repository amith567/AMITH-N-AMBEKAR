<?php
require_once 'db.php';
render_header("Home");

$news_list = get_all_news();
?>

<div class="row mb-4">
    <div class="col-12 border-bottom pb-2 mb-4 d-flex justify-content-between align-items-center">
        <h1 class="fw-bold mb-0 text-uppercase">Latest News</h1>
        <span class="text-muted"><?php echo date('F j, Y'); ?></span>
    </div>
</div>

<?php if (empty($news_list)): ?>
    <div class="alert alert-info text-center py-5">
        <h4>No news articles available.</h4>
        <p class="mb-0">Check back later or log in as administrator to post news.</p>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($news_list as $item): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <?php if (!empty($item['image'])): ?>
                        <img src="<?php echo e($item['image']); ?>" class="card-img-top" alt="<?php echo e($item['title']); ?>" onerror="this.src='https://via.placeholder.com/800x400?text=NewsImage';">
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <span class="badge badge-category text-uppercase"><?php echo e($item['category']); ?></span>
                            <small class="text-muted ms-2"><?php echo e($item['date']); ?></small>
                        </div>
                        <h5 class="card-title fw-bold text-dark mb-2"><?php echo e($item['title']); ?></h5>
                        <p class="card-text text-secondary flex-grow-1"><?php echo e($item['summary']); ?></p>
                        <a href="article.php?id=<?php echo e($item['id']); ?>" class="btn btn-dark w-100 mt-3">Read Article &rarr;</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php render_footer(); ?>
