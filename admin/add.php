<?php
require_once 'auth.php';
require_once 'sitemap_generator.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $slug = $_POST['slug'] ?? '';
    $short_description = $_POST['short_description'] ?? '';
    $content = $_POST['content'] ?? '';
    $category = $_POST['category'] ?? '';
    $tags = $_POST['tags'] ?? '';
    $meta_title = $_POST['meta_title'] ?? '';
    $meta_description = $_POST['meta_description'] ?? '';
    $focus_keyword = $_POST['focus_keyword'] ?? '';
    $author = $_POST['author'] ?? 'Admin';
    $status = $_POST['status'] ?? 'draft';
    
    // File upload logic
    $featured_image = '';
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/blogs/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        
        $tmp_name = $_FILES['featured_image']['tmp_name'];
        $name = basename($_FILES['featured_image']['name']);
        
        // Basic validation
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $new_name = uniqid() . '.' . $ext;
            $dest = $upload_dir . $new_name;
            if (move_uploaded_file($tmp_name, $dest)) {
                $featured_image = 'uploads/blogs/' . $new_name;
            }
        } else {
            $error = "Invalid image format.";
        }
    }

    if (!$error) {
        // Generate slug if empty
        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO blogs (title, slug, short_description, content, featured_image, category, tags, meta_title, meta_description, focus_keyword, author, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $slug, $short_description, $content, $featured_image, $category, $tags, $meta_title, $meta_description, $focus_keyword, $author, $status]);
            
            if ($status === 'published') {
                update_sitemap($slug, 'update');
            }

            header("Location: dashboard.php");
            exit;
        } catch (PDOException $e) {
            $error = "Error adding post: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Blog | FD Group CMS</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
      tinymce.init({
        selector: '#content',
        plugins: 'lists link image code table',
        toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent | link image | code'
      });
    </script>
</head>
<body class="bg-light pb-5">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">FD Group Admin</a>
            <div class="d-flex">
                <a href="dashboard.php" class="btn btn-outline-light">Back to Dashboard</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2>Add New Blog Post</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="card shadow-sm p-4">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Content</label>
                        <textarea id="content" name="content" class="form-control" rows="15"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Short Description (for blog cards)</label>
                        <textarea name="short_description" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="draft">Draft</option>
                            <option value="published">Published</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Featured Image</label>
                        <input type="file" name="featured_image" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label>Category</label>
                        <input type="text" name="category" class="form-control" placeholder="e.g. Injection Molding">
                    </div>
                    <div class="mb-3">
                        <label>Tags (comma separated)</label>
                        <input type="text" name="tags" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Slug (leave blank to auto-generate)</label>
                        <input type="text" name="slug" class="form-control">
                    </div>
                    <hr>
                    <h5>SEO Settings</h5>
                    <div class="mb-3">
                        <label>Meta Title</label>
                        <input type="text" name="meta_title" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Focus Keyword</label>
                        <input type="text" name="focus_keyword" class="form-control">
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-success px-5">Save Post</button>
            </div>
        </form>
    </div>
</body>
</html>
