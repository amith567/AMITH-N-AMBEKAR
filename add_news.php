<?php
require_once 'db.php';
require_admin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image_url = trim($_POST['image_url'] ?? '');

    if (empty($title) || empty($category) || empty($summary) || empty($content)) {
        $error = 'Please fill in all required fields (Title, Category, Summary, Full Content).';
    } else {
        $image_path = handle_image_upload('image_file', $image_url);

        $news_item = [
            'id' => generate_news_id(),
            'title' => $title,
            'category' => $category,
            'summary' => $summary,
            'content' => $content,
            'image' => $image_path,
            'date' => date('Y-m-d')
        ];

        $all_news = get_all_news();
        array_unshift($all_news, $news_item);
        save_all_news($all_news);

        $success = 'News article published successfully! <a href="manage_news.php">Manage Articles</a>';
    }
}

render_header("Add News Article");
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
            <h2 class="fw-bold">Add News Article</h2>
            <a href="manage_news.php" class="btn btn-outline-dark btn-sm">&larr; Back to List</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo e($error); ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 p-4">
            <form action="add_news.php" method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="title" class="form-label fw-bold">Headline Title *</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label fw-bold">Category *</label>
                    <input type="text" class="form-control" id="category" name="category" placeholder="e.g. Technology, Business, Science" required>
                </div>

                <div class="mb-3">
                    <label for="summary" class="form-label fw-bold">Short Summary *</label>
                    <textarea class="form-control" id="summary" name="summary" rows="2" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label fw-bold">Full Article Content *</label>
                    <textarea class="form-control" id="content" name="content" rows="6" required></textarea>
                </div>

                <div class="mb-3 border p-3 rounded bg-light">
                    <label class="form-label fw-bold mb-2">Article Image Options</label>
                    <div class="mb-2">
                        <label for="image_file" class="form-label text-muted fs-7">Upload Image File (JPG, PNG, WEBP)</label>
                        <input type="file" class="form-control" id="image_file" name="image_file" accept="image/*">
                    </div>
                    <div class="text-center my-2 text-muted fw-bold">OR</div>
                    <div>
                        <label for="image_url" class="form-label text-muted fs-7">Image URL</label>
                        <input type="url" class="form-control" id="image_url" name="image_url" placeholder="https://example.com/image.jpg">
                    </div>
                </div>

                <button type="submit" class="btn btn-dark py-2 px-4">Publish Article</button>
            </form>
        </div>
    </div>
</div>

<?php render_footer(); ?>
