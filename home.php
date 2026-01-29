<?php
// Include products first to ensure $PRODUCTS is available
require_once __DIR__ . '/../src/products.php';

global $PRODUCTS;
if (function_exists('route_prefix') && function_exists('asset_prefix') && function_exists('base_url')) {
  $routePrefix = route_prefix();
  $assetPrefix = asset_prefix();
  $baseUrl = base_url();
} else {
  $scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
  $basePath = rtrim(str_replace('index.php', '', $scriptName), '/');
  $routePrefix = ($basePath === '') ? '' : $basePath;
  $assetPrefix = $routePrefix . '/app/public';
  $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $routePrefix;
}

// Featured slider images - using high-quality product images
$sliderImages = [
    [
        'image' => $assetPrefix . '/assets/images/blog/living-elegance-room-clean-luxury.jpg',
        'name' => 'Luxury Living Room',
        'price' => 2500000,
        'category' => 'Sofas'
    ],
    [
        'image' => $assetPrefix . '/assets/images/blog/indoors-bedroom-hotel-flower-valentine.jpg',
        'name' => 'Hotel Suite Bed',
        'price' => 1800000,
        'category' => 'Beds'
    ],
    [
        'image' => $assetPrefix . '/assets/images/blog/pillow-bed.jpg',
        'name' => 'Cozy Pillow Bed',
        'price' => 1600000,
        'category' => 'Beds'
    ],
    [
        'image' => $assetPrefix . '/assets/images/blog/grey-comfortable-armchair-isolated-white-background.jpg',
        'name' => 'Comfort Armchair',
        'price' => 920000,
        'category' => 'Chairs'
    ],
    [
        'image' => $assetPrefix . '/assets/images/blog/1eaecb29-7431-4de2-8600-e3f73b6245b8.jpg',
        'name' => 'Premium Dining Table',
        'price' => 980000,
        'category' => 'Tables'
    ],
    [
        'image' => $assetPrefix . '/assets/images/blog/3365999c-cae8-42ed-8cec-7c4b14271978.jpg',
        'name' => 'Modern Sofa Set',
        'price' => 2200000,
        'category' => 'Sofas'
    ],
    [
        'image' => $assetPrefix . '/assets/images/blog/e541553d-9472-406c-b048-95709a69bbb6.jpg',
        'name' => 'Elegant Bedframe',
        'price' => 1750000,
        'category' => 'Beds'
    ],
    [
        'image' => $assetPrefix . '/assets/images/blog/ead7dfd9-19ec-46d3-a048-0aa550069d27.jpg',
        'name' => 'Contemporary Chair',
        'price' => 650000,
        'category' => 'Chairs'
    ],
    [
        'image' => $assetPrefix . '/assets/images/blog/curtain-with-sunlight.jpg',
        'name' => 'Curtain with Sunlight',
        'price' => 240000,
        'category' => 'Curtains'
    ],
    [
        'image' => $assetPrefix . '/assets/images/blog/curtains.jpg',
        'name' => 'Elegant Curtains',
        'price' => 220000,
        'category' => 'Curtains'
    ]
];

// Use the prepared slider images with their details
$SLIDES = $sliderImages;
?>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <h1>Modern Furniture for Every Home</h1>
    <p>Discover elegant tables, chairs, beds, curtains, and beddings crafted for comfort and style in Uganda.</p>
    <a class="btn" href="<?php echo htmlspecialchars($routePrefix); ?>/shop">Shop Now</a>

    <div class="hero-counters">
      <div class="counter">
        <div class="counter-value" data-target="1500">0</div>
        <div class="counter-label">Happy Clients</div>
      </div>
      <div class="counter">
        <div class="counter-value" data-target="320">0</div>
        <div class="counter-label">Projects Delivered</div>
      </div>
      <div class="counter">
        <div class="counter-value" data-target="12">0</div>
        <div class="counter-label">Years Experience</div>
      </div>
      <div class="counter">
        <div class="counter-value" data-target="2400">0</div>
        <div class="counter-label">Products Crafted</div>
      </div>
    </div>

    <style>
      .hero .hero-counters{ display:grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap:18px; margin-top:22px; }
      .hero .counter{ background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.2); color:#fff; border-radius:14px; padding:14px 16px; backdrop-filter:blur(2px); text-align:center; }
      .hero .counter-value{ font-size:28px; font-weight:700; line-height:1.1; }
      .hero .counter-label{ font-size:12px; opacity:.9; margin-top:6px; letter-spacing:.3px; text-transform:uppercase; }
      @media (max-width: 900px){ .hero .hero-counters{ grid-template-columns: repeat(2, minmax(0,1fr)); } }
      @media (max-width: 520px){ .hero .hero-counters{ grid-template-columns: repeat(2, minmax(0,1fr)); gap:12px; } .hero .counter-value{ font-size:22px; } }
    </style>
    <script>
      (function(){
        const els = Array.from(document.querySelectorAll('.hero .counter-value'));
        if (!els.length) return;
        const easeOut = t => 1 - Math.pow(1 - t, 3);
        const run = el => {
          const target = parseInt(el.getAttribute('data-target')||'0', 10);
          const duration = 1200; // ms
          const start = performance.now();
          const step = now => {
            const p = Math.min(1, (now - start)/duration);
            const val = Math.floor(easeOut(p) * target);
            el.textContent = val.toLocaleString();
            if (p < 1) requestAnimationFrame(step); else el.textContent = target.toLocaleString();
          };
          requestAnimationFrame(step);
        };
        const once = new Set();
        const io = new IntersectionObserver(entries => {
          entries.forEach(e => {
            if (e.isIntersecting && !once.has(e.target)) { once.add(e.target); run(e.target); }
          });
        }, { threshold: 0.4 });
        els.forEach(el => io.observe(el));
      })();
    </script>
  </div>

  <?php
    $cats = [];
    if (is_array($SLIDES)) {
      foreach ($SLIDES as $s) { if (!empty($s['category'])) { $cats[] = (string)$s['category']; } }
    }
    if (empty($cats)) { $cats = ['Sofas & Chairs','Tables','Beds','Curtains','Interior Design','Custom Woodwork']; }
    $cats = array_values(array_unique($cats));
  ?>
  <div class="hero-marquee">
    <div class="hero-marquee-track">
      <?php foreach ($cats as $c): ?>
        <span class="hero-chip"><?php echo htmlspecialchars($c); ?></span>
      <?php endforeach; ?>
      <?php foreach ($cats as $c): ?>
        <span class="hero-chip"><?php echo htmlspecialchars($c); ?></span>
      <?php endforeach; ?>
    </div>
  </div>

  <style>
    .hero{ position:relative; overflow:hidden; }
    .hero-marquee{ position:absolute; left:0; right:0; bottom:0; padding:12px 0; backdrop-filter: blur(2px); }
    .hero-marquee:before{ content:""; position:absolute; left:0; top:0; right:0; bottom:0; background:linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,.25) 35%, rgba(0,0,0,.45) 100%); }
    .hero-marquee-track{ display:flex; gap:16px; width:max-content; padding:0 24px; animation: marquee-left 22s linear infinite; position:relative; }
    .hero-chip{ position:relative; display:inline-flex; align-items:center; gap:8px; color:#fff; background:rgba(255,255,255,.12); border:1px solid rgba(255,255,255,.2); padding:10px 14px; border-radius:999px; font-size:14px; letter-spacing:.2px; backdrop-filter: blur(2px); }
    .hero-chip:before{ content:""; width:8px; height:8px; border-radius:999px; background:#22c55e; box-shadow:0 0 12px rgba(34,197,94,.8); }
    @keyframes marquee-left { 0%{ transform: translateX(0); } 100%{ transform: translateX(-50%); } }
    @media (max-width:768px){ .hero-chip{ font-size:12px; padding:8px 12px; } .hero-marquee{ padding:8px 0; } }
  </style>
</section>

<!-- Modern Full-Width Slider -->
<section class="modern-slider">
  <div class="slider-container">
    <div class="slider-track">
      <?php foreach ($SLIDES as $index => $slide): ?>
        <div class="slide" data-index="<?php echo $index; ?>">
          <div class="slide-image">
            <img src="<?php echo htmlspecialchars($slide['image']); ?>" 
                 alt="<?php echo htmlspecialchars($slide['name'] ?? 'Featured Product'); ?>" 
                 loading="lazy"
                 class="slider-image">
          </div>
          <?php if (isset($slide['name'])): ?>
            <div class="slide-content">
              <h3><?php echo htmlspecialchars($slide['name']); ?></h3>
              <?php if (isset($slide['price'])): ?>
                <div class="price">UGX <?php echo number_format($slide['price']); ?></div>
                <?php if (isset($slide['id'])): ?>
                  <form method="post" action="<?php echo htmlspecialchars($routePrefix); ?>/cart/add" class="add-to-cart-form">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($slide['id']); ?>">
                    <button type="submit" class="btn primary-btn">Add to Cart</button>
                  </form>
                <?php else: ?>
                  <a href="<?php echo htmlspecialchars($routePrefix); ?>/shop" class="btn primary-btn">View in Shop</a>
                <?php endif; ?>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <button class="slider-nav prev" aria-label="Previous slide">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </button>
    <button class="slider-nav next" aria-label="Next slide">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </button>
    <div class="slider-dots">
      <?php foreach ($SLIDES as $index => $slide): ?>
        <button class="slider-dot <?php echo $index === 0 ? 'active' : ''; ?>" 
                data-index="<?php echo $index; ?>" 
                aria-label="Go to slide <?php echo $index + 1; ?>">
          <span class="sr-only">Slide <?php echo $index + 1; ?></span>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Featured Categories - Marquee -->
<section class="featured-categories">
  <div class="container">
    <h2 class="section-title">Shop by Category</h2>
    <?php
      // Build category => image list from PRODUCTS
      $catImages = [];
      if (is_array($PRODUCTS)) {
        foreach ($PRODUCTS as $p) {
          if (!isset($p['category']) || !isset($p['image'])) { continue; }
          $cat = (string)$p['category'];
          if (!isset($catImages[$cat])) { $catImages[$cat] = []; }
          $catImages[$cat][] = $p['image'];
        }
      }
    ?>
    <?php if (!empty($catImages)): ?>
      <div class="cat-marquee-container">
        <div class="cat-marquee-track">
          <?php foreach ($catImages as $catName => $images): ?>
            <?php $imgs = array_slice($images, 0, 3); if (count($imgs) < 3) { $imgs = array_pad($imgs, 3, $imgs[count($imgs)-1] ?? ($assetPrefix.'/assets/images/blog/11288297.png')); } ?>
            <a class="cat-marquee-item" href="<?php echo htmlspecialchars($routePrefix); ?>/shop?category=<?php echo rawurlencode($catName); ?>" aria-label="Browse <?php echo htmlspecialchars($catName); ?>">
              <div class="category-collage">
                <div class="col-img large"><img loading="lazy" src="<?php echo htmlspecialchars($imgs[0]); ?>" alt="<?php echo htmlspecialchars($catName); ?> image"></div>
                <div class="col-stack">
                  <div class="col-img small"><img loading="lazy" src="<?php echo htmlspecialchars($imgs[1]); ?>" alt="<?php echo htmlspecialchars($catName); ?> image"></div>
                  <div class="col-img small"><img loading="lazy" src="<?php echo htmlspecialchars($imgs[2]); ?>" alt="<?php echo htmlspecialchars($catName); ?> image"></div>
                </div>
              </div>
              <div class="cat-badge"><?php echo htmlspecialchars($catName); ?></div>
            </a>
          <?php endforeach; ?>
          <?php // duplicate for seamless scroll ?>
          <?php foreach ($catImages as $catName => $images): ?>
            <?php $imgs = array_slice($images, 0, 3); if (count($imgs) < 3) { $imgs = array_pad($imgs, 3, $imgs[count($imgs)-1] ?? ($assetPrefix.'/assets/images/blog/11288297.png')); } ?>
            <a class="cat-marquee-item" href="<?php echo htmlspecialchars($routePrefix); ?>/shop?category=<?php echo rawurlencode($catName); ?>" aria-label="Browse <?php echo htmlspecialchars($catName); ?>">
              <div class="category-collage">
                <div class="col-img large"><img loading="lazy" src="<?php echo htmlspecialchars($imgs[0]); ?>" alt="<?php echo htmlspecialchars($catName); ?> image"></div>
                <div class="col-stack">
                  <div class="col-img small"><img loading="lazy" src="<?php echo htmlspecialchars($imgs[1]); ?>" alt="<?php echo htmlspecialchars($catName); ?> image"></div>
                  <div class="col-img small"><img loading="lazy" src="<?php echo htmlspecialchars($imgs[2]); ?>" alt="<?php echo htmlspecialchars($catName); ?> image"></div>
                </div>
              </div>
              <div class="cat-badge"><?php echo htmlspecialchars($catName); ?></div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    <?php else: ?>
      <p style="text-align:center;color:#6b7280">Categories will appear here once products are available.</p>
    <?php endif; ?>
  </div>
  
</section>

<!-- Latest Products -->
<section class="latest-products">
  <div class="container">
    <h2 class="section-title">Latest Arrivals</h2>
  </div>
  <div class="marquee-container">
    <div class="marquee-track">
      <?php 
      // Get all products and duplicate them for seamless looping
      $latestProducts = array_merge($PRODUCTS, $PRODUCTS); // Duplicate for seamless loop
      foreach ($latestProducts as $product): 
      ?>
        <div class="marquee-item">
          <div class="product-card">
            <div class="product-image">
              <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <div class="product-info">
              <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
              <?php 
                $rating = isset($product['rating']) ? (float)$product['rating'] : 4.3; 
                $reviews = isset($product['reviews']) ? (int)$product['reviews'] : 24; 
                $full = floor($rating); 
                $half = ($rating - $full) >= 0.5; 
              ?>
              <div class="rating" title="Rated <?php echo number_format($rating,1); ?> out of 5">
                <?php for ($i=0; $i<5; $i++): ?>
                  <?php if ($i < $full): ?>
                    <i class="fas fa-star"></i>
                  <?php elseif ($half && $i === $full): ?>
                    <i class="fas fa-star-half-alt"></i>
                  <?php else: ?>
                    <i class="far fa-star"></i>
                  <?php endif; ?>
                <?php endfor; ?>
                <small>(<?php echo number_format($reviews); ?>)</small>
              </div>
              <div class="product-price">UGX <?php echo number_format($product['price']); ?></div>
              <form method="post" action="<?php echo htmlspecialchars($routePrefix); ?>/cart/add">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id']); ?>">
                <button type="submit" class="btn">Add to Cart</button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="container text-center" style="margin-top: 30px;">
    <a href="<?php echo htmlspecialchars($routePrefix); ?>/shop" class="btn btn-outline">View All Products</a>
  </div>
  </div>
</section>

<!-- Blog Section -->
<section class="blog-section">
  <div class="container">
    <h2 class="section-title">Latest From Our Blog</h2>
    <div class="blog-grid">
      <?php
      // Include blog posts data
      $posts = require __DIR__ . '/../src/blog-posts.php';
      
      // Get the first 3 posts
      $recentPosts = array_slice($posts, 0, 3, true);
      
      foreach ($recentPosts as $slug => $post): 
      ?>
        <article class="blog-card">
          <div class="blog-image">
            <a href="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/blog/<?php echo $slug; ?>">
              <?php
              $postImage = $post['image'];
              if (function_exists('ensure_image_url')) {
                  $imageSrc = ensure_image_url($postImage, ($baseUrl ?? ''));
              } else {
                  if (strpos($postImage, 'http') === 0 || strpos($postImage, '//') === 0) {
                      $imageSrc = $postImage;
                  } elseif (strpos($postImage, '/') === 0) {
                      // Site-absolute path; use as is to avoid double prefixing
                      $imageSrc = $postImage;
                  } else {
                      $imageSrc = rtrim(($baseUrl ?? ''), '/') . '/' . ltrim($postImage, '/');
                  }
              }
              ?>
              <img src="<?php echo htmlspecialchars($imageSrc); ?>" 
                   alt="<?php echo htmlspecialchars($post['title']); ?>"
                   onerror="console.error('Failed to load image:', this.src)">
            </a>
          </div>
          <div class="blog-content">
            <div class="blog-date"><?php echo htmlspecialchars($post['date']); ?></div>
            <h3><a href="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/blog/<?php echo $slug; ?>"><?php echo htmlspecialchars($post['title']); ?></a></h3>
            <p><?php echo htmlspecialchars($post['excerpt']); ?></p>
            <a href="<?php echo htmlspecialchars($baseUrl ?? ''); ?>/blog/<?php echo $slug; ?>" class="read-more">Read More</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>


<?php
  $byCat = ['Tables'=>[], 'Chairs'=>[], 'Beds'=>[], 'Curtains'=>[]];
  if (is_array($PRODUCTS)) {
    foreach ($PRODUCTS as $p) { 
      if (isset($p['category']) && isset($byCat[$p['category']])) {
        $byCat[$p['category']][] = $p; 
      }
    }
  }
?>

<?php foreach ($byCat as $cat => $items): ?>
  <section class="section-title">
    <h2><?php echo htmlspecialchars($cat); ?></h2>
    <p>Explore our latest <?php echo strtolower(htmlspecialchars($cat)); ?> collection</p>
  </section>

  <section class="products-grid">
    <?php foreach ($items as $p): ?>
      <div class="product-card">
        <div class="product-image">
          <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
        </div>
        <div class="product-info">
          <div class="product-title"><?php echo htmlspecialchars($p['name']); ?></div>
          <?php 
            $rating = isset($p['rating']) ? (float)$p['rating'] : 4.3; 
            $reviews = isset($p['reviews']) ? (int)$p['reviews'] : 24; 
            $full = floor($rating); 
            $half = ($rating - $full) >= 0.5; 
          ?>
          <div class="rating" title="Rated <?php echo number_format($rating,1); ?> out of 5">
            <?php for ($i=0; $i<5; $i++): ?>
              <?php if ($i < $full): ?>
                <i class="fas fa-star"></i>
              <?php elseif ($half && $i === $full): ?>
                <i class="fas fa-star-half-alt"></i>
              <?php else: ?>
                <i class="far fa-star"></i>
              <?php endif; ?>
            <?php endfor; ?>
            <small>(<?php echo number_format($reviews); ?>)</small>
          </div>
          <span class="product-price">UGX <?php echo number_format($p['price']); ?></span>
          <form method="post" action="<?php echo htmlspecialchars($routePrefix); ?>/cart/add">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($p['id']); ?>">
            <button type="submit" class="btn">Add to Cart</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
  </section>
<?php endforeach; ?>
