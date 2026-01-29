<div class="page-header">
  <div class="container">
    <h1>Shop</h1>
    <p>Browse our curated selection of furniture.</p>
  </div>
</div>

<main class="shop-page">
  <div class="container">
  <?php $currentCategory = isset($_GET['category']) ? trim($_GET['category']) : ''; ?>
  <?php $query = isset($_GET['q']) ? trim($_GET['q']) : ''; ?>
  <div class="shop-toolbar" id="search">
    <form method="get" action="<?php echo htmlspecialchars($routePrefix ?? (function_exists('route_prefix') ? route_prefix() : rtrim(str_replace('index.php','',($_SERVER['SCRIPT_NAME']??'')),'/'))); ?>/shop" class="shop-search-form">
      <?php if ($currentCategory !== ''): ?>
        <input type="hidden" name="category" value="<?php echo htmlspecialchars($currentCategory); ?>">
      <?php endif; ?>
      <input type="text" name="q" value="<?php echo htmlspecialchars($query); ?>" placeholder="Search products..." aria-label="Search products">
      <button type="submit" class="btn">Search</button>
    </form>
  </div>
  <?php if ($currentCategory !== ''): ?>
    <div class="section-title" style="margin-top:0">
      <h2><?php echo htmlspecialchars($currentCategory); ?></h2>
    </div>
  <?php endif; ?>
  <section class="products-grid">
    <?php
      if (function_exists('route_prefix') && function_exists('asset_prefix')) {
        $routePrefix = route_prefix();
        $assetPrefix = asset_prefix();
      } else {
        $scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
        $basePath = rtrim(str_replace('index.php', '', $scriptName), '/');
        $routePrefix = ($basePath === '') ? '' : $basePath;
        $assetPrefix = $routePrefix . '/app/public';
      }
    ?>
    <?php 
      global $PRODUCTS; 
      $matched = 0;
      foreach ($PRODUCTS as $p): 
        if ($currentCategory !== '' && isset($p['category']) && strcasecmp($p['category'], $currentCategory) !== 0) { continue; }
        if ($query !== '') {
          $hay = strtolower((isset($p['name'])?$p['name']:'') . ' ' . (isset($p['category'])?$p['category']:''));
          if (strpos($hay, strtolower($query)) === false) { continue; }
        }
        $matched++;
    ?>
      <div class="product-card" data-name="<?php echo htmlspecialchars(strtolower($p['name'])); ?>" data-category="<?php echo htmlspecialchars(strtolower($p['category'] ?? '')); ?>">
        <div class="product-image"><img loading="lazy" src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>"></div>
        <div class="product-info">
          <div class="product-title"><?php echo htmlspecialchars($p['name']); ?></div>
          <?php 
            $rating = isset($p['rating']) ? (float)$p['rating'] : 4.3; 
            $reviews = isset($p['reviews']) ? (int)$p['reviews'] : 24; 
            $full = floor($rating); 
            $half = ($rating - $full) >= 0.5; 
          ?>
          <div class="rating" data-id="<?php echo htmlspecialchars($p['id']); ?>" title="Rated <?php echo number_format($rating,1); ?> out of 5">
            <?php for ($i=0; $i<5; $i++): ?>
              <?php if ($i < $full): ?>
                <i class="fas fa-star"></i>
              <?php elseif ($half && $i === $full): ?>
                <i class="fas fa-star-half-alt"></i>
              <?php else: ?>
                <i class="far fa-star"></i>
              <?php endif; ?>
            <?php endfor; ?>
            <small>(<span class="rating-count"><?php echo number_format($reviews); ?></span>)</small>
            <span class="sr-only rating-value"><?php echo number_format($rating,1); ?></span>
          </div>
          <div class="rate-stars" data-id="<?php echo htmlspecialchars($p['id']); ?>" aria-label="Rate this product">
            <i class="fas fa-star" data-value="1"></i>
            <i class="fas fa-star" data-value="2"></i>
            <i class="fas fa-star" data-value="3"></i>
            <i class="fas fa-star" data-value="4"></i>
            <i class="fas fa-star" data-value="5"></i>
          </div>
          <span class="product-price">UGX <?php echo number_format($p['price']); ?></span>
          <form method="post" action="<?php echo htmlspecialchars($routePrefix); ?>/cart/add">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($p['id']); ?>">
            <button type="submit" class="btn">Add to Cart</button>
          </form>
          <form method="post" action="<?php echo htmlspecialchars($routePrefix); ?>/rate" class="rate-form" style="margin-top:8px; display:none; align-items:center; gap:6px;">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($p['id']); ?>">
            <label for="rate_<?php echo htmlspecialchars($p['id']); ?>" style="font-size:12px; color:#6b7280;">Rate</label>
            <select id="rate_<?php echo htmlspecialchars($p['id']); ?>" name="rating" style="padding:6px 8px; border:1px solid #e5e7eb; border-radius:6px; font-size:12px;">
              <option value="5">5</option>
              <option value="4">4</option>
              <option value="3">3</option>
              <option value="2">2</option>
              <option value="1">1</option>
            </select>
            <button type="submit" class="btn btn-outline" style="padding:6px 10px; font-size:12px;">Submit</button>
          </form>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (!isset($matched) || $matched === 0): ?>
      <p style="grid-column:1/-1;color:#555">No products found<?php echo $query!==''? ' for \'' . htmlspecialchars($query) . '\'' : ''; ?>.</p>
    <?php endif; ?>
  </section>
  </div>
</main>
