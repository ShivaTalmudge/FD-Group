<?php
require_once 'config.php';

// Fetch all published blogs, ordered by newest
$stmt = $pdo->query("SELECT * FROM blogs WHERE status = 'published' ORDER BY created_at DESC");
$all_blogs = $stmt->fetchAll();

// Separate the first blog as featured, the rest as latest
$featured_blog = $all_blogs[0] ?? null;
$latest_blogs = array_slice($all_blogs, 1);

// Fetch popular blogs for sidebar
$pop_stmt = $pdo->query("SELECT * FROM blogs WHERE status = 'published' ORDER BY views DESC LIMIT 3");
$popular_blogs = $pop_stmt->fetchAll();

// Fetch unique categories for the sidebar
$cat_stmt = $pdo->query("SELECT DISTINCT category FROM blogs WHERE status = 'published' AND category != ''");
$categories = $cat_stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="x-ua-compatible" content="ie=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- SEO: Title, Description, Canonical -->
  <title>Industrial Manufacturing Blog – Injection Moulding & Fixture Insights | FD Group</title>
  <meta name="description"
    content="Read the latest insights on industrial injection moulding, precision tooling, plastic component manufacturing, and engineering fixtures from FD Group Pune's expert team." />
  <link rel="canonical" href="https://fdgroup.co.in/blog" />

  <!-- SEO: Open Graph -->
  <meta property="og:type" content="blog" />
  <meta property="og:title"
    content="Industrial Manufacturing Blog – Injection Moulding & Fixture Insights | FD Group" />
  <meta property="og:description"
    content="Expert insights on industrial injection moulding, precision tooling, and plastic component manufacturing from FD Group Pune." />
  <meta property="og:url" content="https://fdgroup.co.in/blog" />
  <meta property="og:image" content="https://fdgroup.co.in/img/logo/fifo-new-logo.png" />
  <meta property="og:site_name" content="FD Group" />
  <meta property="og:locale" content="en_IN" />

  <!-- SEO: Twitter Cards -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title"
    content="Industrial Manufacturing Blog – Injection Moulding & Fixture Insights | FD Group" />
  <meta name="twitter:description"
    content="Expert insights on industrial injection moulding, precision tooling, and plastic component manufacturing from FD Group Pune." />
  <meta name="twitter:image" content="https://fdgroup.co.in/img/logo/fifo-new-logo.png" />

  <!-- Favicon -->
  <link rel="shortcut icon" type="image/x-icon" href="img/logo/favicon.png" />

  <!-- Resource Hints -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com" />
  <link rel="dns-prefetch" href="https://www.googletagmanager.com" />

  <!-- Google Analytics 4 -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-T21B0FFW8M"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag() { dataLayer.push(arguments); }
    gtag('js', new Date());
    gtag('config', 'G-T21B0FFW8M');
  </script>

  <!-- CSS -->
  <link rel="stylesheet" href="css/bootstrap.min.css" />
  <link rel="stylesheet" href="css/animate.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/responsive.css" />

  <!-- Schema: Blog (CollectionPage) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Blog",
    "name": "FD Group Industrial Manufacturing Blog",
    "url": "https://fdgroup.co.in/blog",
    "description": "Expert insights on industrial injection moulding, precision tooling, and plastic component manufacturing from FD Group Pune.",
    "publisher": {
      "@type": "Organization",
      "name": "FD Group",
      "url": "https://fdgroup.co.in",
      "logo": {
        "@type": "ImageObject",
        "url": "https://fdgroup.co.in/img/logo/fifo-new-logo.png"
      }
    }
  }
  </script>

  <style>
    /* BLOG SYSTEM CSS - Extends existing design */
    :root {
      --primary-dark: #1e293b;
      --primary-blue: #1e40af;
      --brand-red: #e63946;
      --bg-light: #f8fafc;
      --text-gray: #475569;
    }

    /* 1. Hero Section */
    .blog-hero {
      position: relative;
      background: url('img/turning-milling-header_1.webp') center/cover no-repeat;
      padding: 140px 0 80px;
      margin-bottom: 60px;
    }

    .blog-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(15, 23, 42, 0.75);
    }

    .blog-hero-content {
      position: relative;
      z-index: 2;
      color: #fff;
      text-align: center;
      max-width: 800px;
      margin: 0 auto;
    }

    .blog-hero h1 {
      font-size: 48px;
      font-weight: 800;
      margin-bottom: 20px;
      color: #fff;
    }

    .blog-hero p {
      font-size: 18px;
      color: #cbd5e1;
      margin-bottom: 30px;
    }

    /* Hero Search Bar */
    .blog-search-form {
      display: flex;
      max-width: 600px;
      margin: 0 auto 30px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50px;
      padding: 5px;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .blog-search-form input {
      flex: 1;
      background: transparent;
      border: none;
      padding: 12px 25px;
      color: #fff;
      font-size: 16px;
    }

    .blog-search-form input::placeholder {
      color: rgba(255, 255, 255, 0.6);
    }

    .blog-search-form input:focus {
      outline: none;
    }

    .blog-search-form button {
      background: var(--brand-red);
      color: #fff;
      border: none;
      padding: 10px 30px;
      border-radius: 40px;
      font-weight: 600;
      transition: background 0.3s;
    }

    .blog-search-form button:hover {
      background: #c42b37;
    }

    /* Category Filters */
    .category-filters {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 10px;
    }

    .cat-btn {
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 500;
      text-decoration: none;
      border: 1px solid rgba(255, 255, 255, 0.2);
      transition: all 0.3s;
    }

    .cat-btn:hover,
    .cat-btn.active {
      background: var(--brand-red);
      border-color: var(--brand-red);
      color: #fff;
    }

    /* 2. Featured Blog */
    .featured-blog {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
      overflow: hidden;
      margin-bottom: 60px;
      display: flex;
      flex-wrap: wrap;
    }

    .featured-img {
      width: 50%;
      min-height: 350px;
      background: url('img/blog-featured.jpg') center/cover no-repeat;
      background-color: #e2e8f0;
      /* Fallback */
    }

    .featured-content {
      width: 50%;
      padding: 50px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .cat-badge {
      display: inline-block;
      background: #fee2e2;
      color: var(--brand-red);
      padding: 5px 12px;
      border-radius: 4px;
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      margin-bottom: 15px;
      align-self: flex-start;
    }

    .featured-content h2 {
      font-size: 32px;
      font-weight: 800;
      color: var(--primary-dark);
      margin-bottom: 15px;
      line-height: 1.3;
    }

    .featured-content p {
      font-size: 16px;
      color: var(--text-gray);
      margin-bottom: 25px;
      line-height: 1.7;
    }

    .meta-data {
      display: flex;
      gap: 15px;
      font-size: 13px;
      color: #64748b;
      margin-bottom: 25px;
    }

    .meta-data i {
      color: var(--brand-red);
    }

    @media(max-width: 991px) {

      .featured-img,
      .featured-content {
        width: 100%;
      }

      .featured-content {
        padding: 30px;
      }
    }

    /* 3. Grid & Cards */
    .section-title {
      font-size: 28px;
      font-weight: 800;
      color: var(--primary-dark);
      margin-bottom: 30px;
      position: relative;
      padding-bottom: 15px;
    }

    .section-title::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 50px;
      height: 3px;
      background: var(--brand-red);
    }

    .blog-card {
      background: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
      border: 1px solid #f1f5f9;
      height: 100%;
      transition: transform 0.3s, box-shadow 0.3s;
      display: flex;
      flex-direction: column;
    }

    .blog-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
    }

    .blog-card-img {
      height: 220px;
      width: 100%;
      object-fit: cover;
    }

    .blog-card-body {
      padding: 25px;
      flex: 1;
      display: flex;
      flex-direction: column;
    }

    .blog-card-title {
      font-size: 18px;
      font-weight: 700;
      color: var(--primary-dark);
      margin: 10px 0;
      line-height: 1.4;
      text-decoration: none;
    }

    .blog-card-title:hover {
      color: var(--brand-red);
      text-decoration: none;
    }

    .blog-card-desc {
      font-size: 14px;
      color: var(--text-gray);
      flex: 1;
      margin-bottom: 20px;
    }

    .read-more {
      font-size: 14px;
      font-weight: 700;
      color: var(--brand-red);
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      transition: gap 0.3s;
    }

    .read-more:hover {
      gap: 10px;
      color: #c42b37;
      text-decoration: none;
    }

    /* 4. Sidebar */
    .sidebar-widget {
      background: #fff;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
      border: 1px solid #f1f5f9;
      margin-bottom: 30px;
    }

    .widget-title {
      font-size: 18px;
      font-weight: 700;
      color: var(--primary-dark);
      margin-bottom: 20px;
      padding-bottom: 10px;
      border-bottom: 1px solid #e2e8f0;
    }

    .popular-post {
      display: flex;
      gap: 15px;
      margin-bottom: 15px;
      align-items: center;
    }

    .popular-post img {
      width: 70px;
      height: 70px;
      border-radius: 8px;
      object-fit: cover;
    }

    .popular-post-title {
      font-size: 14px;
      font-weight: 600;
      color: var(--primary-dark);
      text-decoration: none;
      line-height: 1.4;
    }

    .popular-post-title:hover {
      color: var(--brand-red);
    }

    .resource-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 12px 15px;
      background: var(--bg-light);
      border-radius: 6px;
      color: var(--primary-dark);
      font-weight: 600;
      text-decoration: none;
      margin-bottom: 10px;
      transition: background 0.3s;
    }

    .resource-link:hover {
      background: #e2e8f0;
      text-decoration: none;
      color: var(--primary-dark);
    }

    .resource-link i {
      color: var(--brand-red);
    }

    /* 5. Newsletter Section */
    .newsletter-section {
      background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-blue) 100%);
      padding: 60px 0;
      border-radius: 20px;
      margin: 60px 0;
      text-align: center;
      color: #fff;
    }

    .newsletter-section h3 {
      font-size: 28px;
      font-weight: 800;
      color: #fff;
      margin-bottom: 15px;
    }

    .newsletter-section p {
      color: #cbd5e1;
      margin-bottom: 30px;
    }

    .newsletter-form {
      display: flex;
      max-width: 600px;
      margin: 0 auto;
      gap: 10px;
    }

    @media(max-width:576px) {
      .newsletter-form {
        flex-direction: column;
      }
    }

    @media(max-width: 768px) {
      .blog-hero {
        padding: 100px 0 40px;
        margin-bottom: 30px;
      }

      .blog-hero h1 {
        font-size: 32px;
      }

      .featured-img {
        min-height: 200px;
      }

      .featured-content {
        padding: 25px;
      }

      .featured-content h2 {
        font-size: 24px;
      }

      .newsletter-section {
        padding: 40px 20px;
        margin: 40px 0;
      }

      .newsletter-section h3 {
        font-size: 24px;
      }
    }

    .newsletter-form input {
      flex: 1;
      padding: 12px 20px;
      border-radius: 8px;
      border: none;
      font-size: 15px;
    }

    .newsletter-form button {
      background: var(--brand-red);
      color: #fff;
      border: none;
      padding: 12px 30px;
      border-radius: 8px;
      font-weight: 600;
    }

    .newsletter-form button:hover {
      background: #c42b37;
    }

    /* Pagination */
    .custom-pagination .page-item {
      margin: 0 4px;
    }
    .custom-pagination .page-link {
      color: var(--primary-dark);
      border: none;
      border-radius: 6px !important;
      padding: 0 12px;
      font-weight: 600;
      font-size: 14px;
      transition: all 0.3s;
      background: #f1f5f9;
      display: flex;
      align-items: center;
      justify-content: center;
      min-width: 36px;
      height: 36px;
    }
    .custom-pagination .page-item.active .page-link {
      background: var(--brand-red);
      color: #fff;
    }
    .custom-pagination .page-link:hover {
      background: #e2e8f0;
      color: var(--primary-dark);
    }
    .custom-pagination .page-item.active .page-link:hover {
      background: #c42b37;
      color: #fff;
    }
    .custom-pagination .page-item.disabled .page-link {
      color: #94a3b8;
      background: transparent;
    }
  </style>
</head>

<body>
  <!-- header -->
  <header>
    <nav class="navbar navbar-expand-lg fixed-top navbar-light bg-white shadow-sm">
      <div class="container-fluid px-4">
        <!-- LOGO -->
        <a class="navbar-brand d-flex align-items-center" href="./index.html">
          <img loading="lazy" src="img/logo/fifo-new-logo.png" width="60" class="mr-2" alt="FD Group Logo" />
          <span class="font-weight-bold" style="color: #1e293b;">FD GROUP</span>
        </a>

        <!-- TOGGLER -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainMenu">
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse justify-content-end" id="mainMenu">
          <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="aboutDropdown" data-toggle="dropdown">About Us</a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="about.html">Company Background</a>
                <a class="dropdown-item" href="management-team.html">Management Team</a>
              </div>
            </li>
            <li class="nav-item"><a class="nav-link" href="./fifo-engineering/index.html">FIFO Engineering</a></li>
            <li class="nav-item"><a class="nav-link" href="./3d-polymer/index.html">FIFO Polymers</a></li>
            <li class="nav-item"><a class="nav-link" href="./fifo-industries/index.html">FIFO Industries</a></li>
            <li class="nav-item"><a class="nav-link" href="our-market.html">Our Market</a></li>
            <li class="nav-item active"><a class="nav-link" href="/blog">Blog</a></li>
            <li class="nav-item"><a class="nav-link" href="contact.html">Contact Us</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>
  <!-- header-end -->

  <main style="background-color: #f4f9fc;">
    <!-- 1. HERO SECTION -->
    <section class="blog-hero" style="padding-bottom: 150px; overflow: hidden; margin-bottom: 40px;">
      <div class="container" style="position: relative; z-index: 2;">
        <div class="blog-hero-content">

          <nav aria-label="breadcrumb" style="margin-bottom: 20px;">
            <ol class="breadcrumb justify-content-center"
              style="background:transparent; padding:0; font-size:14px; margin-bottom:0;">
              <li class="breadcrumb-item"><a href="index.html" style="color:#cbd5e1;">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page" style="color:#fff;">Blog</li>
            </ol>
          </nav>

          <h1>Industrial Insights & Knowledge Hub</h1>
          <p>Explore expert articles, engineering guides, and manufacturing breakthroughs from FD Group's precision specialists.</p>

          <!-- Search Form -->
          <form class="blog-search-form" onsubmit="event.preventDefault();">
            <input type="text" id="blogSearchInput" placeholder="Search articles, topics, keywords...">
            <button type="button" id="blogSearchBtn"><i class="fas fa-search"></i></button>
          </form>

          <!-- Category Filters -->
          <div class="category-filters" id="blogCategoryFilters">
            <a href="javascript:void(0)" class="cat-btn active" data-filter="all">All</a>
            <a href="javascript:void(0)" class="cat-btn" data-filter="Injection Molding">Injection Molding</a>
            <a href="javascript:void(0)" class="cat-btn" data-filter="Manufacturing Strategy">Manufacturing Strategy</a>
            <a href="javascript:void(0)" class="cat-btn" data-filter="Engineering Solutions">Engineering Solutions</a>
            <a href="javascript:void(0)" class="cat-btn" data-filter="Quality Assurance">Quality Assurance</a>
          </div>

        </div>
      </div>
      
      <!-- Curved SVG Divider -->
      <div style="position: absolute; bottom: 0; left: 0; width: 100%; overflow: hidden; line-height: 0; z-index: 1;">
        <svg viewBox="0 0 1200 120" preserveAspectRatio="none" style="display: block; width: calc(100% + 1.3px); height: 80px;">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C59.71,118,130.65,133.45,200.7,118.7,243.6,109.68,284.14,79.52,321.39,56.44Z" style="fill: #f4f9fc;"></path>
        </svg>
      </div>
    </section>

    <div class="container" id="blogContainer">

      <!-- 2. FEATURED BLOG -->
      <?php if ($featured_blog): ?>
      <section class="featured-blog blog-article-item" data-category="<?= htmlspecialchars($featured_blog['category']) ?>" data-title="<?= htmlspecialchars($featured_blog['title']) ?>">
        <div class="featured-img" style="background-image: url('<?= htmlspecialchars($featured_blog['featured_image'] ?? 'img/blog-featured.jpg') ?>');"></div>
        <div class="featured-content">
          <span class="cat-badge"><?= htmlspecialchars($featured_blog['category']) ?></span>
          <h2><?= htmlspecialchars($featured_blog['title']) ?></h2>
          <div class="meta-data">
            <span>Published: <?= date('F j, Y', strtotime($featured_blog['created_at'])) ?></span>
            <span>Author: <?= htmlspecialchars($featured_blog['author']) ?></span>
            <span>Read Time: 8 min</span>
          </div>
          <p><?= htmlspecialchars($featured_blog['short_description']) ?></p>
          <a href="/blog/<?= htmlspecialchars($featured_blog['slug']) ?>" class="read-more">Read Full Article <i
              class="fas fa-arrow-right"></i></a>
        </div>
      </section>
      <?php endif; ?>

      <div class="row">
        <!-- LATEST ARTICLES GRID -->
        <div class="col-lg-8">
          <h3 class="section-title">Latest Articles</h3>
          <div class="row" id="latestArticlesGrid">
            <?php foreach ($latest_blogs as $blog): ?>
            <div class="col-md-6 mb-4 blog-article-item" data-category="<?= htmlspecialchars($blog['category']) ?>" data-title="<?= htmlspecialchars($blog['title']) ?>">
              <a href="/blog/<?= htmlspecialchars($blog['slug']) ?>" style="text-decoration: none;">
                <div class="blog-card">
                  <img src="<?= htmlspecialchars($blog['featured_image'] ?? 'img/about2.jpg') ?>" alt="<?= htmlspecialchars($blog['title']) ?>" class="blog-card-img" loading="lazy" width="640" height="220">
                  <div class="blog-card-body">
                    <span class="cat-badge"><?= htmlspecialchars($blog['category']) ?></span>
                    <h4 class="blog-card-title"><?= htmlspecialchars($blog['title']) ?></h4>
                    <p class="blog-card-desc"><?= htmlspecialchars($blog['short_description']) ?></p>
                    <span class="read-more">Read Full Article <i class="fas fa-arrow-right"></i></span>
                  </div>
                </div>
              </a>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- POPULAR ARTICLES SIDEBAR -->
        <div class="col-lg-4">
          <div class="sidebar-widget">
            <h4 class="widget-title">Popular Articles</h4>
            <?php foreach($popular_blogs as $p_blog): ?>
            <div class="popular-post">
              <img src="<?= htmlspecialchars($p_blog['featured_image'] ?? 'img/injection_molding_blog.png') ?>" alt="<?= htmlspecialchars($p_blog['title']) ?>" width="70" height="70" loading="lazy">
              <div>
                <a href="/blog/<?= htmlspecialchars($p_blog['slug']) ?>" class="popular-post-title"><?= htmlspecialchars($p_blog['title']) ?></a>
                <div style="font-size: 12px; color: #64748b; margin-top: 5px;"><i class="fas fa-calendar-alt"></i> <?= date('M j, Y', strtotime($p_blog['created_at'])) ?></div>
              </div>
            </div>
            <?php endforeach; ?>

          </div>
          
          <!-- Category Widget -->
          <div class="sidebar-widget mt-4">
            <h4 class="widget-title">Categories</h4>
            <?php foreach($categories as $cat): ?>
            <a href="#" class="resource-link"><i class="fas fa-folder"></i> <?= htmlspecialchars($cat) ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>


      <!-- Pagination -->
      <nav aria-label="Blog pagination" class="mt-5 mb-5">
        <ul class="pagination justify-content-center custom-pagination">
          <li class="page-item disabled">
            <a class="page-link" href="#" tabindex="-1">Previous</a>
          </li>
          <li class="page-item active"><a class="page-link" href="#">1</a></li>
          <li class="page-item"><a class="page-link" href="#">2</a></li>
          <li class="page-item">
            <a class="page-link" href="#">Next</a>
          </li>
        </ul>
      </nav>

    </div>
  </main>

  <!-- footer -->
  <footer class="footer bg-light text-dark pt-4 pt-md-5 pb-3">
    <div class="container">
      <div class="row">
        <!-- Logo & Description -->
        <div class="col-12 col-md-3 mb-3 mb-md-4">
          <img loading="lazy" src="img/logo/fifo-logo-footer.png" alt="FD Group Logo" class="mb-2 mb-md-3 footer-logo" />
        </div>

        <!-- Services -->
        <div class="col-6 col-md-3 mb-3 mb-md-4">
          <h6 class="text-uppercase font-weight-bold mb-2 mb-md-3" style="font-size: 0.9rem;">Our Services</h6>
          <ul class="list-unstyled" style="font-size: 0.9rem;">
            <li class="mb-1"><a href="./fifo-engineering/index.html">FIFO Engineering</a></li>
            <li class="mb-1"><a href="./fifo-industries/index.html">FIFO Industries</a></li>
            <li class="mb-1"><a href="./3d-polymer/index.html">FIFO Polymers</a></li>
          </ul>
        </div>

        <!-- Quick Links -->
        <div class="col-6 col-md-3 mb-3 mb-md-4">
          <h6 class="text-uppercase font-weight-bold mb-2 mb-md-3" style="font-size: 0.9rem;">Quick Links</h6>
          <ul class="list-unstyled" style="font-size: 0.9rem;">
            <li class="mb-1"><a href="about.html">About Us</a></li>
            <li class="mb-1"><a href="our-market.html">Our Market</a></li>
            <li class="mb-1"><a href="/blog">Blog</a></li>
            <li class="mb-1"><a href="contact.html">Contact Us</a></li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div class="col-12 col-md-3 mb-2 mb-md-4">
          <h6 class="text-uppercase font-weight-bold mb-2 mb-md-3" style="font-size: 0.9rem;">Contact</h6>
          <p style="color: white; font-size: 0.9rem; margin-bottom: 8px;">
            <i class="fas fa-map-marker-alt mr-2" style="color: white"></i>
            S-Block 147, Bhosari, MIDC Pune-411039
          </p>
          <p style="color: white; font-size: 0.9rem; margin-bottom: 8px;">
            <i class="fas fa-phone-alt mr-2" style="color: #fff"></i> +91 8482836581
          </p>
          <p style="color: white; font-size: 0.9rem; margin-bottom: 0;">
            <i class="fas fa-envelope mr-2" style="color: #fff"></i>director@fdgroup.co.in
          </p>
        </div>
      </div>
    </div>
  </footer>
  <div class="container">
    <div class="copyright-wrap">
      <div class="container">
        <div class="copyright-text text-center">
          <p>
            FIFO Group. All rights reserved. © Managed &amp; Updated By <a href="https://stackvel.in/" target="_blank"><b>Stackvel Solutions</b></a>
          </p>
        </div>
      </div>
    </div>
  </div>
  <!-- footer-end -->

  <!-- JS here -->
  <script src="js/vendor/jquery-1.12.4.min.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>

<!-- Global Back to Top -->
<style>
  #globalBackToTop {
    display: flex;
    opacity: 0;
    pointer-events: none;
    position: fixed;
    bottom: 30px;
    right: 30px;
    z-index: 9999;
    border: none;
    outline: none;
    background: linear-gradient(135deg, #2563eb 0%, #6366f1 100%);
    color: white;
    cursor: pointer;
    border-radius: 50%;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    width: 50px;
    height: 50px;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
  }
  #globalBackToTop:hover {
    background: linear-gradient(135deg, #1d4ed8 0%, #4f46e5 100%);
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.4);
  }
  #globalBackToTop svg {
    width: 20px;
    height: 20px;
    fill: white;
  }
  #globalBackToTop.show {
    opacity: 1;
    pointer-events: auto;
  }
</style>
<button id="globalBackToTop" title="Go to top">
  <svg viewBox="0 0 384 512"><path d="M214.6 41.4c-12.5-12.5-32.8-12.5-45.3 0l-160 160c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L160 141.2V448c0 17.7 14.3 32 32 32s32-14.3 32-32V141.2L329.4 246.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3l-160-160z"/></svg>
</button>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    var bttBtn = document.getElementById("globalBackToTop");
    if (bttBtn) {
      window.addEventListener("scroll", function() {
        if (window.pageYOffset > 300) {
          bttBtn.classList.add("show");
        } else {
          bttBtn.classList.remove("show");
        }
      });
      bttBtn.addEventListener("click", function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    }
  });
</script>
<!-- End Global Back to Top -->

<!-- Blog Search and Filter Script -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
    var searchInput = document.getElementById("blogSearchInput");
    var filterBtns = document.querySelectorAll(".cat-btn");
    var articles = document.querySelectorAll(".blog-article-item");

    function filterArticles() {
      var query = searchInput.value.toLowerCase();
      var activeFilter = document.querySelector(".cat-btn.active").getAttribute("data-filter").toLowerCase();

      articles.forEach(function(article) {
        var title = (article.getAttribute("data-title") || "").toLowerCase();
        var category = (article.getAttribute("data-category") || "").toLowerCase();
        
        var matchesSearch = title.includes(query) || category.includes(query);
        var matchesCategory = (activeFilter === "all") || (category === activeFilter);

        // For featured-blog, if it's display: none, we might want to hide its section, but since it has class blog-article-item, display: none works.
        if (matchesSearch && matchesCategory) {
          article.style.display = "";
        } else {
          article.style.display = "none";
        }
      });
    }

    if (searchInput && filterBtns.length > 0) {
      searchInput.addEventListener("keyup", filterArticles);
      
      filterBtns.forEach(function(btn) {
        btn.addEventListener("click", function() {
          filterBtns.forEach(function(b) { b.classList.remove("active"); });
          this.classList.add("active");
          filterArticles();
        });
      });
    }
  });
</script>

</body>

</html>