<?php
require_once 'auth.php';
require_once 'sitemap_generator.php';

$id = $_GET['id'] ?? null;

if ($id) {
    // Get slug first to update sitemap
    $stmt = $pdo->prepare("SELECT slug, featured_image FROM blogs WHERE id = ?");
    $stmt->execute([$id]);
    $blog = $stmt->fetch();

    if ($blog) {
        // Delete image if exists
        if ($blog['featured_image'] && file_exists(__DIR__ . '/../' . $blog['featured_image'])) {
            unlink(__DIR__ . '/../' . $blog['featured_image']);
        }

        // Delete from DB
        $stmt = $pdo->prepare("DELETE FROM blogs WHERE id = ?");
        $stmt->execute([$id]);

        // Remove from sitemap
        update_sitemap($blog['slug'], 'remove');
    }
}

header("Location: dashboard.php");
exit;
?>
