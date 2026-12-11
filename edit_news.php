<?php
require_once 'db.php';
require_admin();

$id = $_GET['id'] ?? '';
$article = get_news_by_id($id);

if (!$article) {
    header('Location: manage_news.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');

    if (empty($title) || empty($category) || empty($summary) || empty($content)) {
        $error = 'Please fill in all required fields.';
    } else {
        $current_image = !empty($image_url) ? $image_url : $article['image'];
        $final_image = handle_image_upload('image_file', $current_image);

        $all_news = get_all_news();
        foreach ($all_news as &$item) {
            if ($item['id'] === $id) {
                $item['title'] = $title;
                $item['category'] = $category;
                $item['summary'] = $summary;
                $item['content'] = $content;
                $item['image'] = $final_image;
                break;
            }
        }

        save_all_news($all_news);
        $article = get_news_by_id($id);
        $success = 'Article updated successfully! <a href="manage_news.php">Back to Manage List</a>';
    }
}

render_header("Edit News Article");
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
            <h2 class="fw-bold">Edit Article</h2>
            <a href="manage_news.php" class="btn btn-outline-dark btn-sm">&larr; Back to List</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo e($error); ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 p-4">
            <form action="edit_news.php?id=<?php echo e($id); ?>" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="title" class="form-label fw-bold">Headline Title *</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?php echo e($article['title']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label fw-bold">Category *</label>
                    <input type="text" class="form-control" id="category" name="category" value="<?php echo e($article['category']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="summary" class="form-label fw-bold">Short Summary *</label>
                    <textarea class="form-control" id="summary" name="summary" rows="2" required><?php echo e($article['summary']); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label fw-bold">Full Article Content *</label>
                    <textarea class="form-control" id="content" name="content" rows="6" required><?php echo e($article['content']); ?></textarea>
                </div>

                <div class="mb-3 border p-3 rounded bg-light">
                    <label class="form-label fw-bold mb-2">Update Article Image</label>
                    <?php if (!empty($article['image'])): ?>
                        <div class="mb-3">
                            <small class="text-muted d-block mb-1">Current Image:</small>
                            <img src="<?php echo e($article['image']); ?>" style="max-height: 100px; object-fit: cover;" class="rounded border">
                        </div>
                    <?php endif; ?>
                    <div class="mb-2">
                        <label for="image_file" class="form-label text-muted fs-7">Upload New Image File (Optional)</label>
                        <input type="file" class="form-control" id="image_file" name="image_file" accept="image/*">
                    </div>
                    <div class="text-center my-2 text-muted fw-bold">OR</div>
                    <div>
                        <label for="image_url" class="form-label text-muted fs-7">New Image URL (Optional)</label>
                        <input type="url" class="form-control" id="image_url" name="image_url" placeholder="https://example.com/image.jpg">
                    </div>
                </div>

                <button type="submit" class="btn btn-dark py-2 px-4">Update Article</button>
            </form>
        </div>
    </div>
</div>

<?php render_footer(); ?>
