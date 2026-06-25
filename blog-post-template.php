<?php
require_once 'config.php';

$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    header("Location: /blog");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM blogs WHERE slug = ? AND status = 'published'");
$stmt->execute([$slug]);
$blog = $stmt->fetch();

if (!$blog) {
    header("Location: /blog");
    exit;
}

// Increment views
$pdo->prepare("UPDATE blogs SET views = views + 1 WHERE id = ?")->execute([$blog['id']]);

// Fetch related posts (same category, different id)
$rel_stmt = $pdo->prepare("SELECT * FROM blogs WHERE category = ? AND id != ? AND status = 'published' ORDER BY created_at DESC LIMIT 3");
$rel_stmt->execute([$blog['category'], $blog['id']]);
$related_blogs = $rel_stmt->fetchAll();

$featured_image_url = 'https://fdgroup.co.in/' . ($blog['featured_image'] ? $blog['featured_image'] : '/img/blog-featured.jpg');
$post_url = 'https://fdgroup.co.in/blog/' . htmlspecialchars($blog['slug']);
$publish_date = date('c', strtotime($blog['created_at']));
$modified_date = date('c', strtotime($blog['updated_at']));
$keywords = htmlspecialchars($blog['tags']);
?>
<!DOCTYPE html>
<html class="no-js" lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="x-ua-compatible" content="ie=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- SEO: Title, Description, Canonical -->
  <title><?= htmlspecialchars($blog['meta_title'] ? $blog['meta_title'] : $blog['title']) ?> - FD Group Blog</title>
  <meta name="description" content="<?= htmlspecialchars($blog['meta_description'] ? $blog['meta_description'] : $blog['short_description']) ?>" />
  <link rel="canonical" href="<?= $post_url ?>" />

  <!-- SEO: Open Graph (Social Sharing) -->
  <meta property="og:type" content="article" />
  <meta property="og:title" content="<?= htmlspecialchars($blog['title']) ?>" />
  <meta property="og:description" content="<?= htmlspecialchars($blog['meta_description'] ? $blog['meta_description'] : $blog['short_description']) ?>" />
  <meta property="og:url" content="<?= $post_url ?>" />
  <meta property="og:image" content="<?= $featured_image_url ?>" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:site_name" content="FD Group" />
  <meta property="og:locale" content="en_IN" />
  <meta property="article:published_time" content="<?= $publish_date ?>" />
  <meta property="article:author" content="<?= htmlspecialchars($blog['author']) ?>" />
  <meta property="article:section" content="<?= htmlspecialchars($blog['category']) ?>" />

  <!-- SEO: Twitter Cards -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= htmlspecialchars($blog['title']) ?>" />
  <meta name="twitter:description" content="<?= htmlspecialchars($blog['meta_description'] ? $blog['meta_description'] : $blog['short_description']) ?>" />
  <meta name="twitter:image" content="<?= $featured_image_url ?>" />

  <!-- Favicon -->
  <link rel="shortcut icon" type="image/x-icon" href="/img/logo/favicon.png" />

  <!-- Resource Hints -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com" />
  <link rel="dns-prefetch" href="https://www.googletagmanager.com" />

  <!-- Google Analytics 4: deferred until page is interactive -->
  <script>
    window.addEventListener('load', function() {
      var s = document.createElement('script');
      s.src = 'https://www.googletagmanager.com/gtag/js?id=G-T21B0FFW8M';
      s.async = true;
      document.head.appendChild(s);
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-T21B0FFW8M', { 'send_page_view': true });
    });
  </script>

  <!-- CSS -->
  <link rel="stylesheet" href="/css/bootstrap.min.css" />
  <link rel="stylesheet" href="/css/style.css" />
  <!-- FontAwesome: async load to prevent render-blocking -->
  <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style"
    onload="this.onload=null;this.rel='stylesheet'" />
  <noscript>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  </noscript>

  <!-- SweetAlert2 (Needed for Contact Form) -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Schema: BlogPosting (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BlogPosting",
    "headline": <?= json_encode($blog['title']) ?>,
    "description": <?= json_encode($blog['short_description']) ?>,
    "image": <?= json_encode($featured_image_url) ?>,
    "url": <?= json_encode($post_url) ?>,
    "datePublished": "<?= $publish_date ?>",
    "dateModified": "<?= $modified_date ?>",
    "author": {
      "@type": "Organization",
      "name": <?= json_encode($blog['author']) ?>,
      "url": "https://fdgroup.co.in"
    },
    "publisher": {
      "@type": "Organization",
      "name": "FD Group",
      "url": "https://fdgroup.co.in",
      "logo": {
        "@type": "ImageObject",
        "url": "https://fdgroup.co.in/img/logo/fifo-new-logo.png"
      }
    },
    "mainEntityOfPage": {
      "@type": "WebPage",
      "@id": <?= json_encode($post_url) ?>
    },
    "keywords": <?= json_encode($keywords) ?>,
    "articleSection": <?= json_encode($blog['category']) ?>,
    "inLanguage": "en-IN"
  }
  </script>

  <!-- Breadcrumb Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "BreadcrumbList",
    "itemListElement": [
      {
        "@type": "ListItem",
        "position": 1,
        "name": "Home",
        "item": "https://fdgroup.co.in/"
      },
      {
        "@type": "ListItem",
        "position": 2,
        "name": "Blog",
        "item": "https://fdgroup.co.in/blog"
      },
      {
        "@type": "ListItem",
        "position": 3,
        "name": <?= json_encode($blog['title']) ?>,
        "item": <?= json_encode($post_url) ?>
      }
    ]
  }
  </script>

  <style>
    /* =========================================
       BLOG POST PAGE STYLES
       ========================================= */
    :root {
      --primary-dark: #1e293b;
      --brand-red: #e63946;
    }

    .blog-hero {
      position: relative;
      width: 100%;
      min-height: 420px;
      background: url('/img/turning-milling-header_1.webp') center / cover no-repeat;
      display: flex;
      align-items: center;
      overflow: hidden;
      margin-top: 80px; /* Offset for fixed header */
    }

    .blog-hero::before {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(15, 23, 42, 0.7);
    }

    .blog-hero-content {
      position: relative;
      z-index: 2;
      padding: 60px 0;
      max-width: 900px;
      margin: 0 auto;
      text-align: center;
    }

    .blog-label {
      display: inline-block;
      margin-bottom: 15px;
      font-size: 14px;
      font-weight: 700;
      letter-spacing: 2px;
      color: var(--brand-red);
      text-transform: uppercase;
      background: rgba(255,255,255,0.1);
      padding: 5px 15px;
      border-radius: 20px;
      border: 1px solid rgba(255,255,255,0.2);
    }

    .blog-hero h1 {
      font-size: 46px;
      line-height: 1.25;
      font-weight: 800;
      color: #ffffff;
      margin-bottom: 25px;
    }

    .blog-meta-bar {
      display: flex;
      justify-content: center;
      gap: 25px;
      flex-wrap: wrap;
      font-size: 15px;
      color: #cbd5e1;
      font-weight: 500;
    }

    .blog-meta-bar i {
      margin-right: 6px;
      color: var(--brand-red);
    }

    @media (max-width: 768px) {
      .blog-hero h1 { font-size: 32px; }
    }

    /* ---- Article Body ---- */
    .blog-article {
      padding: 60px 0;
    }

    .article-body {
      font-size: 18px;
      line-height: 1.8;
      color: #334155;
    }

    .article-body h2 {
      font-size: 32px;
      font-weight: 800;
      margin: 50px 0 20px;
      color: var(--primary-dark);
      position: relative;
      padding-bottom: 10px;
    }
    
    .article-body h2::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 60px;
      height: 3px;
      background: var(--brand-red);
    }

    .article-body h3 {
      font-size: 24px;
      font-weight: 700;
      margin: 35px 0 15px;
      color: var(--primary-dark);
    }

    .article-body p {
      margin-bottom: 25px;
    }

    .article-body ul, .article-body ol {
      margin-bottom: 25px;
      padding-left: 30px;
    }

    .article-body li {
      margin-bottom: 10px;
    }

    .article-body img {
      width: 100%;
      border-radius: 12px;
      margin: 35px 0;
      box-shadow: 0 5px 25px rgba(0,0,0,0.1);
    }

    .article-body blockquote {
      border-left: 5px solid var(--brand-red);
      margin: 40px 0;
      padding: 25px 30px;
      background: #f8fafc;
      font-style: italic;
      font-size: 20px;
      color: var(--primary-dark);
      border-radius: 0 12px 12px 0;
    }

    /* ---- FAQ Section ---- */
    .faq-section {
      background: #f8fafc;
      border-radius: 12px;
      padding: 40px;
      margin: 60px 0;
      border: 1px solid #e2e8f0;
    }
    .faq-section h2 { margin-top: 0 !important; border-bottom: none !important; }
    .faq-section h2::after { display: none; }
    
    .faq-item {
      margin-bottom: 20px;
      border-bottom: 1px solid #e2e8f0;
      padding-bottom: 20px;
    }
    .faq-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    .faq-question {
      font-size: 18px;
      font-weight: 700;
      color: var(--primary-dark);
      margin-bottom: 10px;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .faq-question i { color: var(--brand-red); transition: transform 0.3s; }
    .faq-answer {
      font-size: 16px;
      color: #475569;
      display: none;
      padding-top: 10px;
    }

    /* ---- Share Bar ---- */
    .share-bar {
      display: flex;
      align-items: center;
      gap: 15px;
      margin: 60px 0;
      padding: 30px 0;
      border-top: 1px solid #e2e8f0;
      border-bottom: 1px solid #e2e8f0;
    }

    .share-bar span {
      font-weight: 700;
      color: var(--primary-dark);
    }

    .share-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 20px;
      border-radius: 50px;
      font-size: 14px;
      font-weight: 600;
      text-decoration: none;
      color: #fff;
      transition: opacity 0.3s, transform 0.3s;
    }

    .share-btn:hover { opacity: 0.9; transform: translateY(-2px); color: #fff; text-decoration: none;}
    .share-btn.linkedin { background: #0077b5; }
    .share-btn.whatsapp { background: #25d366; }
    .share-btn.twitter  { background: #1da1f2; }

    /* ---- Form Styling ---- */
    .blog-contact-form {
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.08);
      border: 1px solid #e2e8f0;
    }
    .blog-contact-form h3 {
      font-size: 24px;
      font-weight: 800;
      margin-bottom: 25px;
      color: var(--primary-dark);
    }
    .contact-field input, .contact-field textarea {
      width: 100%;
      padding: 15px;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      margin-bottom: 20px;
      font-family: inherit;
    }
    .contact-field textarea { height: 150px; resize: vertical; }
    .contact-field input:focus, .contact-field textarea:focus {
      outline: none;
      border-color: var(--brand-red);
    }

    /* ---- Sidebar Widgets ---- */
    .sidebar-widget {
      background: #f8fafc;
      border-radius: 12px;
      padding: 30px;
      margin-bottom: 40px;
      border: 1px solid #e2e8f0;
    }
    .sidebar-widget h4 {
      font-size: 20px;
      font-weight: 800;
      color: var(--primary-dark);
      margin-bottom: 20px;
      padding-bottom: 10px;
      border-bottom: 2px solid var(--brand-red);
      display: inline-block;
    }
    .related-service-link {
      display: block;
      padding: 12px 15px;
      background: #fff;
      border-radius: 6px;
      color: var(--primary-dark);
      font-weight: 600;
      text-decoration: none;
      margin-bottom: 10px;
      border: 1px solid #e2e8f0;
      transition: all 0.3s;
    }
    .related-service-link:hover {
      background: var(--brand-red);
      color: #fff;
      border-color: var(--brand-red);
      text-decoration: none;
    }
    .related-service-link i { float: right; margin-top: 4px; }

    /* ---- CTA ---- */
    .blog-cta {
      background: linear-gradient(135deg, var(--primary-dark) 0%, #1e40af 100%);
      padding: 80px 0;
      text-align: center;
      color: #fff;
      margin-top: 40px;
    }
    .blog-cta h2 {
      font-size: 36px;
      font-weight: 800;
      margin-bottom: 15px;
      color: #fff;
    }
    .blog-cta p {
      font-size: 18px;
      color: #cbd5e1;
      margin-bottom: 35px;
    }
    .blog-cta .btn-cta {
      display: inline-block;
      padding: 15px 40px;
      background: var(--brand-red);
      color: #fff;
      border-radius: 50px;
      font-weight: 700;
      font-size: 16px;
      text-decoration: none;
      transition: background 0.3s;
      margin: 0 10px 10px;
    }
    .blog-cta .btn-cta:hover { background: #c62e3a; }
    .blog-cta .btn-outline {
      background: transparent;
      border: 2px solid #fff;
    }
    .blog-cta .btn-outline:hover { background: #fff; color: var(--primary-dark); }
  </style>
</head>

<body>
  <!-- ============ HEADER ============ -->
  <header>
    <nav class="navbar navbar-expand-lg fixed-top navbar-light bg-white shadow-sm">
      <div class="container-fluid px-4">
        <!-- LOGO -->
        <a class="navbar-brand d-flex align-items-center" href="/index.html">
          <img loading="lazy" src="/img/logo/fifo-new-logo.png" width="60" class="mr-2" alt="FD Group Logo" />
          <span class="font-weight-bold" style="color:#1e293b;">FD GROUP</span>
        </a>

        <!-- TOGGLER -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainMenu">
          <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENU -->
        <div class="collapse navbar-collapse justify-content-end" id="mainMenu">
          <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="/index.html">Home</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="aboutDropdown" data-toggle="dropdown">About Us</a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="/about.html">Company Background</a>
                <a class="dropdown-item" href="/management-team.html">Management Team</a>
              </div>
            </li>
            <li class="nav-item"><a class="nav-link" href="fifo-engineering/index.html">FIFO Engineering</a></li>
            <li class="nav-item"><a class="nav-link" href="3d-polymer/index.html">FIFO Polymers</a></li>
            <li class="nav-item"><a class="nav-link" href="fifo-industries/index.html">FIFO Industries</a></li>
            <li class="nav-item"><a class="nav-link" href="/our-market.html">Our Market</a></li>
            <li class="nav-item active"><a class="nav-link" href="/blog">Blog</a></li>
            <li class="nav-item"><a class="nav-link" href="/contact.html">Contact Us</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main>

    <!-- ============ BLOG HERO ============ -->
    <section class="blog-hero" style="background-image: url('../<?= htmlspecialchars($blog['featured_image'] ? $blog['featured_image'] : '/img/turning-milling-header_1.webp') ?>');">
      <div class="container">
        <div class="blog-hero-content">
          <nav aria-label="breadcrumb" style="margin-bottom: 20px;">
            <ol class="breadcrumb justify-content-center" style="background:transparent; padding:0; font-size:14px; margin-bottom:0;">
              <li class="breadcrumb-item"><a href="../index.html" style="color:#cbd5e1;">Home</a></li>
              <li class="breadcrumb-item"><a href="../blog.php" style="color:#cbd5e1;">Blog</a></li>
              <li class="breadcrumb-item active" aria-current="page" style="color:#fff;"><?= htmlspecialchars($blog['title']) ?></li>
            </ol>
          </nav>

          <span class="blog-label"><?= htmlspecialchars($blog['category']) ?></span>
          <h1><?= htmlspecialchars($blog['title']) ?></h1>
          
          <div class="blog-meta-bar">
            <span><i class="far fa-calendar-alt"></i> <?= date('F j, Y', strtotime($blog['created_at'])) ?></span>
            <span><i class="fas fa-user"></i> By <?= htmlspecialchars($blog['author']) ?></span>
            <span><i class="far fa-eye"></i> <?= $blog['views'] ?> views</span>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ BLOG ARTICLE ============ -->
    <section class="blog-article">
      <div class="container">
        <div class="row">

          <!-- ---- ARTICLE CONTENT (LEFT) ---- -->
          <div class="col-lg-8">
            
            <div class="article-body">
                <?= $blog['content'] ?>
            </div>

            <!-- Share Bar -->
            <div class="share-bar">
              <span>Share this article:</span>
              <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($post_url) ?>" class="share-btn linkedin" target="_blank"><i class="fab fa-linkedin-in"></i> LinkedIn</a>
              <a href="https://wa.me/?text=<?= urlencode($post_url) ?>" class="share-btn whatsapp" target="_blank"><i class="fab fa-whatsapp"></i> WhatsApp</a>
              <a href="https://twitter.com/intent/tweet?url=<?= urlencode($post_url) ?>&text=<?= urlencode($blog['title']) ?>" class="share-btn twitter" target="_blank"><i class="fab fa-twitter"></i> Twitter</a>
            </div>

            <!-- SECTION 8: CONTACT FORM (Matches Contact.html structure exactly) -->
            <div class="blog-contact-form" id="inquiry-form">
              <h3>Have a Requirement? Let's Discuss.</h3>
              <form id="contactForm" action="/contact-form.php" method="POST">
                <div style="display:none !important;"><input type="text" name="website_url" tabindex="-1" autocomplete="off" /></div>
                
                <div class="contact-field mb-20">
                  <input type="text" id="name" name="name" placeholder="Full Name *" required />
                </div>
                
                <div class="contact-field mb-20">
                  <input type="email" id="email" name="email" placeholder="Email Address *" required />
                </div>
                
                <div class="contact-field mb-20">
                  <input type="text" id="phone" name="phone" placeholder="Phone Number *" required />
                </div>
                
                <div class="contact-field mb-20">
                  <textarea id="message" name="message" placeholder="Describe your manufacturing or engineering requirement... *" required></textarea>
                </div>
                
                <button type="submit" class="btn-cta" style="background:var(--brand-red); color:#fff; border:none; padding:15px 30px; border-radius:8px; font-weight:700; cursor:pointer;">
                  <span class="text-style">Send Inquiry</span> <i class="fas fa-paper-plane ml-2"></i>
                </button>
              </form>
            </div>

          </div>
          <!-- ---- END ARTICLE CONTENT ---- -->

          <!-- ---- SIDEBAR (RIGHT) ---- -->
          <div class="col-lg-4 mt-5 mt-lg-0">

            <!-- SECTION 6: RELATED SERVICES -->
            <div class="sidebar-widget">
              <h4>Related Services</h4>
              <a href="fifo-industries/moulding-capability.html" class="related-service-link">Injection Molding <i class="fas fa-chevron-right"></i></a>
              <a href="fifo-industries/tooling-facility.html" class="related-service-link">Tool Design <i class="fas fa-chevron-right"></i></a>
              <a href="3d-polymer/insert-molding.html" class="related-service-link">Insert Molding <i class="fas fa-chevron-right"></i></a>
              <a href="fifo-engineering/checking-fixture.html" class="related-service-link">Checking Fixtures <i class="fas fa-chevron-right"></i></a>
              <a href="fifo-engineering/press-tools.html" class="related-service-link">Press Tools <i class="fas fa-chevron-right"></i></a>
            </div>

            <!-- SECTION 5: RELATED BLOGS -->
            <div class="sidebar-widget">
              <h4>Related Articles</h4>
              
              <?php foreach($related_blogs as $rb): ?>
              <div style="margin-bottom:20px; padding-bottom:20px; border-bottom:1px solid #e2e8f0;">
                <img src="../<?= htmlspecialchars($rb['featured_image'] ? $rb['featured_image'] : '/img/blog-placeholder-1.webp') ?>" alt="Thumb" style="width:100%; height:120px; object-fit:cover; border-radius:8px; margin-bottom:10px;">
                <a href="/blog/<?= htmlspecialchars($rb['slug']) ?>" style="font-weight:700; color:var(--primary-dark); font-size:15px; text-decoration:none;"><?= htmlspecialchars($rb['title']) ?></a>
              </div>
              <?php endforeach; ?>
            </div>

            <!-- About FD Group Box -->
            <div class="sidebar-widget" style="background:var(--primary-dark); color:#fff; border:none;">
              <h4 style="color:#fff; border-color:var(--brand-red);">About FD Group</h4>
              <p style="font-size:14px; color:#cbd5e1; line-height:1.6; margin-bottom:20px;">
                FD Group is a leading precision industrial mould manufacturer in Pune, operating three specialized divisions since 2015.
              </p>
              <a href="/about.html" style="color:var(--brand-red); font-weight:700; text-decoration:none;">Learn More <i class="fas fa-arrow-right"></i></a>
            </div>

          </div>
          <!-- ---- END SIDEBAR ---- -->

        </div>
      </div>
    </section>

    <!-- ============ SECTION 7: MANDATORY CTA SECTION ============ -->
    <section class="blog-cta">
      <div class="container">
        <h2>Looking for Reliable Manufacturing Solutions?</h2>
        <p>Contact FD Group today. Our team of 45+ engineers is ready to deliver precision, quality, and on-time execution for your next project.</p>
        <a href="#inquiry-form" class="btn-cta">Request a Quote</a>
        <a href="/contact.html" class="btn-cta btn-outline">Contact Us</a>
        
        <div style="margin-top:30px; display:flex; justify-content:center; gap:30px; flex-wrap:wrap;">
          <a href="tel:+918482836581" style="color:#fff; font-size:18px; text-decoration:none; font-weight:600;"><i class="fas fa-phone-alt" style="color:var(--brand-red);"></i> +91 8482836581</a>
          <a href="mailto:director@fdgroup.co.in" style="color:#fff; font-size:18px; text-decoration:none; font-weight:600;"><i class="fas fa-envelope" style="color:var(--brand-red);"></i> director@fdgroup.co.in</a>
        </div>
      </div>
    </section>

  </main>

  <!-- ============ FOOTER ============ -->
  <footer class="footer bg-light text-dark pt-4 pt-md-5 pb-3">
    <div class="container">
      <div class="row">
        <!-- Logo & Description -->
        <div class="col-12 col-md-3 mb-3 mb-md-4">
          <img loading="lazy" src="/img/logo/fifo-logo-footer.png" alt="FD Group Logo" class="mb-2 mb-md-3 footer-logo" />
        </div>

        <!-- Services -->
        <div class="col-6 col-md-3 mb-3 mb-md-4">
          <h6 class="text-uppercase font-weight-bold mb-2 mb-md-3" style="font-size: 0.9rem;">Our Services</h6>
          <ul class="list-unstyled" style="font-size: 0.9rem;">
            <li class="mb-1"><a href="/fifo-engineering/index.html">FIFO Engineering</a></li>
            <li class="mb-1"><a href="/fifo-industries/index.html">FIFO Industries</a></li>
            <li class="mb-1"><a href="/3d-polymer/index.html">FIFO Polymers</a></li>
          </ul>
        </div>

        <!-- Quick Links -->
        <div class="col-6 col-md-3 mb-3 mb-md-4">
          <h6 class="text-uppercase font-weight-bold mb-2 mb-md-3" style="font-size: 0.9rem;">Quick Links</h6>
          <ul class="list-unstyled" style="font-size: 0.9rem;">
            <li class="mb-1"><a href="/about.html">About Us</a></li>
            <li class="mb-1"><a href="/our-market.html">Our Market</a></li>
            <li class="mb-1"><a href="/blog">Blog</a></li>
            <li class="mb-1"><a href="/contact.html">Contact Us</a></li>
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

  <!-- JS -->
  <script src="/js/vendor/jquery-1.12.4.min.js"></script>
  <script src="/js/popper.min.js"></script>
  <script src="/js/bootstrap.min.js"></script>

  <!-- FAQ Accordion Script -->
  <script>
    $(document).ready(function(){
      $('.faq-question').click(function(){
        $(this).next('.faq-answer').slideToggle(300);
        $(this).find('i').toggleClass('fa-plus fa-minus');
      });
    });
  </script>

  <!-- Contact Form AJAX Validation Script (Matches contact.html) -->
  <script>
    $(document).ready(function () {
      $('#contactForm').submit(function (e) {
        e.preventDefault();

        let name = $('#name').val().trim();
        let email = $('#email').val().trim();
        let phone = $('#phone').val().trim();
        let message = $('#message').val().trim();

        let name_regex = /^[a-zA-Z\s]+$/;
        let email_regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (phone === "") {
          Swal.fire({ icon: 'warning', title: 'Missing Phone', text: 'Please enter your phone number', timer: 2000, showConfirmButton: false });
          $('#phone').focus(); return false;
        }
        if (!name.match(name_regex)) {
          Swal.fire({ icon: 'warning', title: 'Invalid Name', text: 'Only letters and spaces allowed', timer: 2000, showConfirmButton: false });
          $('#name').focus(); return false;
        }
        if (!email.match(email_regex)) {
          Swal.fire({ icon: 'warning', title: 'Invalid Email', text: 'Please enter a valid email', timer: 2000, showConfirmButton: false });
          $('#email').focus(); return false;
        }
        if (message === "") {
          Swal.fire({ icon: 'warning', title: 'Empty Message', text: 'Please write your message', timer: 2000, showConfirmButton: false });
          $('#message').focus(); return false;
        }

        $('.btn-cta').prop('disabled', true);
        $('.text-style').text('Sending...');

        let formData = new FormData(this);

        $.ajax({
          url: "/contact-form.php",
          type: "POST",
          data: formData,
          contentType: false,
          processData: false,
          success: function (response) {
            if (response.trim() === "sent") {
              Swal.fire({ icon: 'success', title: 'Message Sent 🚀', text: 'We’ll get back to you soon!', timer: 3000, showConfirmButton: false });
              $('#contactForm')[0].reset();
              $('.text-style').text('Sent');
              setTimeout(() => {
                $('.btn-cta').prop('disabled', false);
                $('.text-style').text('Send Inquiry');
              }, 3000);
            } else {
              Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong. Try again.', timer: 3000, showConfirmButton: false });
              $('.btn-cta').prop('disabled', false);
              $('.text-style').text('Send Inquiry');
            }
          },
          error: function () {
            Swal.fire({ icon: 'error', title: 'Server Error', text: 'Could not connect to the server.', timer: 3000, showConfirmButton: false });
            $('.btn-cta').prop('disabled', false);
            $('.text-style').text('Send Inquiry');
          }
        });
      });
    });
  </script>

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

</body>
</html>

