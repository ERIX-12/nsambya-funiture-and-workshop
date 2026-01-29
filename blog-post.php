<?php
// Get the base URL from the router
$baseUrl = $baseUrl ?? '';
$assetPrefix = $assetPrefix ?? $baseUrl;

// Ensure blog posts data is available for sidebars/related
$postsFile = __DIR__ . '/../src/blog-posts.php';
if (!file_exists($postsFile)) {
    die('Blog posts file not found');
}
$posts = require $postsFile;

// Slug and post are expected to be injected by the router
// Fallback: if not provided, try to derive from query (legacy)
if (!isset($slug) || !isset($post)) {
    $slug = $slug ?? ($_GET['slug'] ?? '');
    if ($slug !== '' && isset($posts[$slug])) {
        $post = $posts[$slug];
    }
}

// Validate post
if (!isset($post) || !isset($slug) || !isset($posts[$slug])) {
    header('Location: ' . rtrim($baseUrl, '/') . '/blog');
    exit;
}

$title = $post['title'];
?>

<!-- Blog Post Content -->
<section class="blog-post-section">
    <div class="container">
        <div class="blog-post-container">
            <article class="blog-post">
                <!-- Post Header -->
                <div class="blog-post-header">
                    <a href="<?php echo htmlspecialchars(rtrim($baseUrl, '/')); ?>/blog" class="back-to-blog">
                        <i class="fas fa-arrow-left"></i> Back to Blog
                    </a>
                    <h1 class="blog-post-title"><?php echo htmlspecialchars($post['title']); ?></h1>
                    <div class="blog-post-meta">
                        <span class="post-date">
                            <i class="far fa-calendar-alt"></i> <?php echo htmlspecialchars($post['date']); ?>
                        </span>
                        <span class="post-category">
                            <i class="fas fa-tag"></i> <?php echo htmlspecialchars($post['category']); ?>
                        </span>
                        <span class="post-author">
                            <i class="fas fa-user"></i> By <?php echo htmlspecialchars($post['author']); ?>
                        </span>
                    </div>
                </div>
                
                <!-- Featured Image -->
                <div class="blog-post-featured-image">
                    <?php
                    // Ensure the image path is absolute from the domain root or fully qualified
                    $imagePath = $post['image'];
                    if (strpos($imagePath, 'http') !== 0 && strpos($imagePath, '//') !== 0) {
                        // If not site-absolute, join with baseUrl
                        if (strpos($imagePath, '/') !== 0) {
                            $imagePath = rtrim($baseUrl, '/') . '/' . ltrim($imagePath, '/');
                        }
                    }
                    $imagePath = htmlspecialchars($imagePath);
                    ?>
                    <img src="<?php echo $imagePath; ?>" 
                         alt="<?php echo htmlspecialchars($post['title']); ?>" 
                         class="featured-image"
                         onerror="console.error('Failed to load image:', this.src)">
                </div>
                
                <!-- Post Content -->
                <div class="blog-post-content">
                    <?php 
                    // Process content to fix image paths
                    $content = $post['content'];
                    
                    // Get the base URL
                    $baseUrl = $baseUrl ?? '';
                    
                    // Function to ensure absolute URLs for images
                    $ensureAbsoluteUrl = function($url) use ($baseUrl) {
                        // If it's already an absolute URL, return as is
                        if (strpos($url, 'http') === 0 || strpos($url, '//') === 0) {
                            return $url;
                        }
                        
                        // If it starts with a slash, it's already relative to the domain
                        if (strpos($url, '/') === 0) {
                            return $url;
                        }
                        
                        // Otherwise, prepend the base URL
                        return rtrim($baseUrl, '/') . '/' . ltrim($url, '/');
                    };
                    
                    // Process all image tags
                    $content = preg_replace_callback(
                        '/(<img[^>]+src=[\'\"])([^\'\"]+)([\'\"][^>]*>)/i', 
                        function($matches) use ($ensureAbsoluteUrl) {
                            $src = $ensureAbsoluteUrl($matches[2]);
                            return $matches[1] . $src . $matches[3];
                        }, 
                        $content
                    );
                    
                    echo $content;
                    ?>
                </div>
                
                <!-- Social Sharing -->
                <div class="blog-post-share">
                    <span class="share-title">Share this post:</span>
                    <div class="social-share-buttons">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                           target="_blank" 
                           class="social-share-btn facebook"
                           aria-label="Share on Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                           target="_blank" 
                           class="social-share-btn twitter"
                           aria-label="Share on Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://pinterest.com/pin/create/button/?url=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&media=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . rtrim($assetPrefix, '/') . $post['image']); ?>" 
                           target="_blank" 
                           class="social-share-btn pinterest"
                           aria-label="Share on Pinterest">
                            <i class="fab fa-pinterest-p"></i>
                        </a>
                        <a href="mailto:?subject=<?php echo urlencode($post['title']); ?>&body=Check%20out%20this%20article:%20<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                           class="social-share-btn email"
                           aria-label="Share via Email">
                            <i class="fas fa-envelope"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Author Bio -->
                <div class="author-bio">
                    <div class="author-avatar">
                        <?php 
                          $avatar = rtrim($baseUrl, '/') . '/app/public/assets/images/author-placeholder.jpg';
                        ?>
                        <img src="<?php echo htmlspecialchars($avatar); ?>" alt="<?php echo htmlspecialchars($post['author']); ?>" width="80" height="80">
                    </div>
                    <div class="author-info">
                        <h4>About <?php echo htmlspecialchars($post['author']); ?></h4>
                        <p>Furniture and interior design expert with over 5 years of experience in creating beautiful and functional living spaces.</p>
                    </div>
                </div>
            </article>
            
            <!-- Sidebar -->
            <aside class="blog-sidebar">
                <div class="sidebar-widget">
                    <h3 class="widget-title">Categories</h3>
                    <ul class="categories-list">
                        <?php
                        $categories = [];
                        foreach ($posts as $p) {
                            if (!in_array($p['category'], $categories)) {
                                $categories[] = $p['category'];
                                echo '<li><a href="#">' . htmlspecialchars($p['category']) . '</a></li>';
                            }
                        }
                        ?>
                    </ul>
                </div>
                
                <div class="sidebar-widget">
                    <h3 class="widget-title">Recent Posts</h3>
                    <ul class="recent-posts">
                        <?php
                        $recentPosts = array_slice($posts, 0, 3, true);
                        foreach ($recentPosts as $recentSlug => $recentPost) {
                            echo '<li>';
                            echo '  <a href="' . htmlspecialchars(rtrim($baseUrl, '/')) . '/blog/' . $recentSlug . '" class="recent-post">';
                            $recentImagePath = $recentPost['image'];
                            if (strpos($recentImagePath, 'http') !== 0 && strpos($recentImagePath, '//') !== 0) {
                                if (strpos($recentImagePath, '/') !== 0) {
                                    $recentImagePath = rtrim($baseUrl, '/') . '/' . ltrim($recentImagePath, '/');
                                }
                            }
                            echo '    <img src="' . $recentImagePath . '" alt="' . htmlspecialchars($recentPost['title']) . '" onerror="console.error(\'Failed to load image:\', this.src)">';
                            echo '    <div class="recent-post-info">';
                            echo '      <h4><a href="' . htmlspecialchars(rtrim($baseUrl, '/')) . '/blog/' . $recentSlug . '">' . htmlspecialchars($recentPost['title']) . '</a></h4>';
                            echo '      <span class="post-date">' . htmlspecialchars($recentPost['date']) . '</span>';
                            echo '    </div>';
                            echo '  </a>';
                            echo '</li>';
                        }
                        ?>
                    </ul>
                </div>
                
                <div class="sidebar-widget">
                    <h3 class="widget-title">Tags</h3>
                    <div class="tag-cloud">
                        <a href="#">Furniture</a>
                        <a href="#">Interior Design</a>
                        <a href="#">Home Decor</a>
                        <a href="#">DIY</a>
                        <a href="#">Tips</a>
                        <a href="#">Modern</a>
                        <a href="#">Minimalist</a>
                        <a href="#">Luxury</a>
                    </div>
                </div>
            </aside>
        </div>
        
        <!-- Related Posts -->
        <div class="related-posts">
            <h2 class="section-title">You Might Also Like</h2>
            <div class="blog-grid">
                <?php
                // Show up to 3 related posts (excluding current post)
                $relatedCount = 0;
                foreach ($posts as $relatedSlug => $relatedPost) {
                    if ($relatedSlug !== $slug && $relatedCount < 3) {
                        $relHref = htmlspecialchars(rtrim($baseUrl, '/')) . '/blog/' . $relatedSlug;
                        $relImg = $relatedPost['image'];
                        if (strpos($relImg, 'http') !== 0 && strpos($relImg, '//') !== 0) {
                            if (strpos($relImg, '/') === 0) {
                                // keep site-absolute
                            } else {
                                $relImg = rtrim($baseUrl, '/') . '/' . ltrim($relImg, '/');
                            }
                        }
                        echo '<article class="blog-card">';
                        echo '  <div class="blog-image">';
                        echo '    <a href="' . $relHref . '">';
                        echo '      <img src="' . htmlspecialchars($relImg) . '" alt="' . htmlspecialchars($relatedPost['title']) . '">';
                        echo '    </a>';
                        echo '  </div>';
                        echo '  <div class="blog-content">';
                        echo '    <div class="blog-date">' . htmlspecialchars($relatedPost['date']) . '</div>';
                        echo '    <h3><a href="' . $relHref . '">' . htmlspecialchars($relatedPost['title']) . '</a></h3>';
                        echo '    <p>' . htmlspecialchars($relatedPost['excerpt']) . '</p>';
                        echo '    <a href="' . $relHref . '" class="read-more">Read More</a>';
                        echo '  </div>';
                        echo '</article>';
                        $relatedCount++;
                    }
                }
                ?>
            </div>
        </div>
    </div>
</section>
