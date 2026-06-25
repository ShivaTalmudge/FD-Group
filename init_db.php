<?php
// init_db.php
// This script initializes the database and creates the required 'blogs' table.

$host = 'localhost';
$user = 'root';
$pass = 'Shiva@_123';
$db   = 'fdgroup_blog';

try {
    // 1. Connect without DB to create it if it doesn't exist
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    
    // 2. Connect to the newly created DB
    $pdo->exec("USE `$db`;");
    
    // 3. Create 'blogs' table exactly as requested
    $sql = "CREATE TABLE IF NOT EXISTS `blogs` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(255) NOT NULL,
        `slug` VARCHAR(255) NOT NULL UNIQUE,
        `short_description` TEXT,
        `content` LONGTEXT,
        `featured_image` VARCHAR(255),
        `category` VARCHAR(100),
        `tags` VARCHAR(255),
        `meta_title` VARCHAR(255),
        `meta_description` TEXT,
        `focus_keyword` VARCHAR(100),
        `author` VARCHAR(100) DEFAULT 'Admin',
        `status` ENUM('draft', 'published') DEFAULT 'draft',
        `views` INT DEFAULT 0,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
        `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    
    $pdo->exec($sql);
    echo "Database and table 'blogs' created successfully.\n";

    // 4. Insert existing static blogs to prevent data loss
    $blogs = [
        [
            'title' => 'What Is Injection Molding?',
            'slug' => 'what-is-injection-molding',
            'short_description' => 'Injection molding is a manufacturing process for producing parts in large volume...',
            'content' => '<p>Injection molding is one of the most common methods of producing plastic parts...</p>',
            'featured_image' => 'img/injection_molding_blog.png',
            'category' => 'Injection Molding',
            'tags' => 'Manufacturing, Plastics',
            'meta_title' => 'What Is Injection Molding? | FD Group',
            'meta_description' => 'Learn the basics of injection molding...',
            'focus_keyword' => 'injection molding',
            'author' => 'FD Group',
            'status' => 'published'
        ],
        [
            'title' => 'Injection Molding vs. 3D Printing: Which Is Right for Your Product?',
            'slug' => 'injection-molding-vs-3d-printing',
            'short_description' => 'Understand the critical differences between additive manufacturing (3D printing) and injection molding...',
            'content' => '<p>When deciding between injection molding and 3D printing...</p>',
            'featured_image' => 'img/im_vs_3dp_blog.png',
            'category' => 'Manufacturing Strategy',
            'tags' => '3D Printing, Injection Molding',
            'meta_title' => 'Injection Molding vs. 3D Printing | FD Group',
            'meta_description' => 'Compare the pros and cons of injection molding versus 3D printing...',
            'focus_keyword' => 'injection molding vs 3d printing',
            'author' => 'FD Group',
            'status' => 'published'
        ]
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO `blogs` 
        (title, slug, short_description, content, featured_image, category, tags, meta_title, meta_description, focus_keyword, author, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    foreach ($blogs as $b) {
        $stmt->execute([
            $b['title'], $b['slug'], $b['short_description'], $b['content'], 
            $b['featured_image'], $b['category'], $b['tags'], 
            $b['meta_title'], $b['meta_description'], $b['focus_keyword'], 
            $b['author'], $b['status']
        ]);
    }
    
    echo "Sample data inserted.\n";

} catch (PDOException $e) {
    die("DB Init Error: " . $e->getMessage() . "\n");
}
?>
