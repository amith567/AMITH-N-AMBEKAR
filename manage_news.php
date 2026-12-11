<?php
require_once 'db.php';
require_admin();

$news = get_all_news();

render_header("Manage News Articles");
?>

<div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
    <h2 class="fw-bold m-0">Manage News Articles</h2>
    <div>
        <a href="admin.php" class="btn btn-outline-dark btn-sm me-2">&larr; Dashboard</a>
        <a href="add_news.php" class="btn btn-dark btn-sm">+ Add New Article</a>
    </div>
</div>

<?php if (empty($news)): ?>
    <div class="alert alert-info text-center py-4">No articles found. Click "+ Add New Article" to create one.</div>
<?php else: ?>
    <div class="table-responsive card shadow-sm border-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width: 10%;">Image</th>
                    <th style="width: 35%;">Headline</th>
                    <th style="width: 15%;">Category</th>
                    <th style="width: 15%;">Date</th>
                    <th style="width: 25%;" class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($news as $item): ?>
                    <tr>
                        <td>
                            <?php if (!empty($item['image'])): ?>
                                <img src="<?php echo e($item['image']); ?>" alt="thumbnail" style="width: 50px; height: 40px; object-fit: cover;" class="rounded" onerror="this.src='https://via.placeholder.com/50';">
                            <?php else: ?>
                                <span class="badge bg-secondary">No Img</span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold"><?php echo e($item['title']); ?></td>
                        <td><span class="badge badge-category"><?php echo e($item['category']); ?></span></td>
                        <td><?php echo e($item['date']); ?></td>
                        <td class="text-end">
                            <a href="article.php?id=<?php echo e($item['id']); ?>" class="btn btn-sm btn-outline-dark me-1" target="_blank">View</a>
                            <a href="edit_news.php?id=<?php echo e($item['id']); ?>" class="btn btn-sm btn-dark me-1">Edit</a>
                            <a href="delete_news.php?id=<?php echo e($item['id']); ?>" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php render_footer(); ?>
