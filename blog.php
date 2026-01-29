<?php
// Get the base URL from the router
$baseUrl = $baseUrl ?? '';
$assetPrefix = $assetPrefix ?? $baseUrl;

// Ensure base URL ends with a single slash
$baseUrl = rtrim($baseUrl, '/');

// Use injected $posts (from DB) if available; otherwise fallback to static file
if (!isset($posts) || !is_array($posts) || empty($posts)) {
    $postsFile = __DIR__ . '/../src/blog-posts.php';
    if (file_exists($postsFile)) {
        $posts = require $postsFile;
    } else {
        $posts = [];
    }
}
$title = 'Our Blog | Nsambya Furniture Workshop';
?>

<!-- Blog Header -->
<section class="page-header">
    <div class="container">
        <h1>Our Blog</h1>
        <p>Discover the latest trends, tips, and inspiration for your home</p>
    </div>
</section>

<!-- Blog Posts Grid -->
<section class="blog-listing-section">
    <div class="container">
        <div class="blog-grid">
            <?php foreach ($posts as $slug => $post): ?>
                <article class="blog-card">
                    <div class="blog-card-image">
                        <a href="<?php echo $baseUrl; ?>/blog/<?php echo htmlspecialchars($slug); ?>">
                            <?php
                            $imagePath = $post['image'];
                            if (function_exists('ensure_image_url')) {
                                $imagePath = ensure_image_url($imagePath, $baseUrl);
                            } else {
                                if (strpos($imagePath, 'http') !== 0 && strpos($imagePath, '//') !== 0) {
                                    if (strpos($imagePath, '/') === 0) {
                                        // site-absolute path, leave as-is
                                    } else {
                                        $imagePath = rtrim($baseUrl, '/') . '/' . ltrim($imagePath, '/');
                                    }
                                }
                            }
                            $imagePath = htmlspecialchars($imagePath);
                            ?>
                            <img src="<?php echo $imagePath; ?>" 
                                 alt="<?php echo htmlspecialchars($post['title']); ?>" 
                                 onerror="this.src='<?php echo rtrim($baseUrl, '/'); ?>/assets/images/placeholder.svg';">
                        </a>
                    </div>
                    <div class="blog-card-content">
                        <div class="blog-meta">
                            <span class="blog-date"><?php echo htmlspecialchars($post['date']); ?></span>
                            <span class="blog-category"><?php echo htmlspecialchars($post['category']); ?></span>
                        </div>
                        <h2 class="blog-title">
                            <a href="<?php echo $baseUrl; ?>/blog/<?php echo htmlspecialchars($slug); ?>">
                                <?php echo htmlspecialchars($post['title']); ?>
                            </a>
                        </h2>
                        <p class="blog-excerpt"><?php echo htmlspecialchars($post['excerpt']); ?></p>
                        <a href="<?php echo rtrim($baseUrl, '/'); ?>/blog/<?php echo htmlspecialchars($slug); ?>" class="read-more">
                            Read More <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-box">
            <h2>Subscribe to Our Newsletter</h2>
            <p>Get the latest updates, tips, and exclusive offers straight to your inbox.</p>
            <form class="newsletter-form" action="#" method="post">
                <input type="email" name="email" placeholder="Enter your email address" required>
                <button type="submit" class="btn btn-primary">Subscribe</button>
            </form>
        </div>
    </div>
</section>
