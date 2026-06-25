<?php
require_once 'auth.php';
require_once 'sitemap_generator.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM blogs WHERE id = ?");
$stmt->execute([$id]);
$blog = $stmt->fetch();

if (!$blog) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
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
    
    $featured_image = $blog['featured_image'];
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/blogs/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
        
        $tmp_name = $_FILES['featured_image']['tmp_name'];
        $name = basename($_FILES['featured_image']['name']);
        
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $new_name = uniqid() . '.' . $ext;
            $dest = $upload_dir . $new_name;
            if (move_uploaded_file($tmp_name, $dest)) {
                // remove old
                if ($featured_image && file_exists(__DIR__ . '/../' . $featured_image)) {
                    unlink(__DIR__ . '/../' . $featured_image);
                }
                $featured_image = 'uploads/blogs/' . $new_name;
            }
        } else {
            $error = "Invalid image format.";
        }
    }

    if (!$error) {
        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        }

        try {
            $stmt = $pdo->prepare("UPDATE blogs SET title=?, slug=?, short_description=?, content=?, featured_image=?, category=?, tags=?, meta_title=?, meta_description=?, focus_keyword=?, author=?, status=? WHERE id=?");
            $stmt->execute([$title, $slug, $short_description, $content, $featured_image, $category, $tags, $meta_title, $meta_description, $focus_keyword, $author, $status, $id]);
            
            if ($status === 'published') {
                update_sitemap($slug, 'update');
            } else {
                update_sitemap($slug, 'remove');
            }

            header("Location: dashboard.php");
            exit;
        } catch (PDOException $e) {
            $error = "Error updating post: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Blog | FD Group CMS</title>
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
        <h2>Edit Blog Post</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="card shadow-sm p-4">
            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($blog['title']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Content</label>
                        <textarea id="content" name="content" class="form-control" rows="15"><?= htmlspecialchars($blog['content']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Short Description</label>
                        <textarea name="short_description" class="form-control" rows="3"><?= htmlspecialchars($blog['short_description']) ?></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" <?= $blog['status'] == 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= $blog['status'] == 'published' ? 'selected' : '' ?>>Published</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Featured Image</label>
                        <?php if ($blog['featured_image']): ?>
                            <div class="mb-2">
                                <img src="../<?= htmlspecialchars($blog['featured_image']) ?>" alt="Current Image" class="img-thumbnail" width="150">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="featured_image" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label>Category</label>
                        <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($blog['category']) ?>">
                    </div>
                    <div class="mb-3">
                        <label>Tags (comma separated)</label>
                        <input type="text" name="tags" class="form-control" value="<?= htmlspecialchars($blog['tags']) ?>">
                    </div>
                    <div class="mb-3">
                        <label>Slug</label>
                        <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($blog['slug']) ?>">
                    </div>
                    <hr>
                    <h5>SEO Settings</h5>
                    <div class="mb-3">
                        <label>Meta Title</label>
                        <input type="text" name="meta_title" class="form-control" value="<?= htmlspecialchars($blog['meta_title']) ?>">
                    </div>
                    <div class="mb-3">
                        <label>Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="3"><?= htmlspecialchars($blog['meta_description']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label>Focus Keyword</label>
                        <input type="text" name="focus_keyword" class="form-control" value="<?= htmlspecialchars($blog['focus_keyword']) ?>">
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary px-5">Update Post</button>
            </div>
        </form>
    </div>
</body>
</html>
