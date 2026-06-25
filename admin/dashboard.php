<?php
require_once 'auth.php';

$stmt = $pdo->query("SELECT id, title, slug, status, views, created_at FROM blogs ORDER BY id DESC");
$blogs = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | FD Group CMS</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">FD Group Admin</a>
            <div class="d-flex">
                <a href="../blog.php" target="_blank" class="btn btn-outline-light me-2">View Site</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Blog Posts</h2>
            <a href="add.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Post</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Date</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($blogs)): ?>
                            <tr><td colspan="6" class="text-center py-4">No blogs found.</td></tr>
                        <?php else: ?>
                            <?php foreach($blogs as $blog): ?>
                            <tr>
                                <td><?= $blog['id'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($blog['title']) ?></strong><br>
                                    <small class="text-muted">/blog/<?= htmlspecialchars($blog['slug']) ?></small>
                                </td>
                                <td>
                                    <?php if($blog['status'] == 'published'): ?>
                                        <span class="badge bg-success">Published</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Draft</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $blog['views'] ?></td>
                                <td><?= date('M j, Y', strtotime($blog['created_at'])) ?></td>
                                <td class="text-end">
                                    <a href="edit.php?id=<?= $blog['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i> Edit</a>
                                    <a href="delete.php?id=<?= $blog['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this post?');"><i class="fas fa-trash"></i> Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
