<?php
// Gallery page showing all product images in a masonry-like grid
global $PRODUCTS;
if (function_exists('route_prefix') && function_exists('asset_prefix')) {
  $routePrefix = route_prefix();
  $assetPrefix = asset_prefix();
} else {
  $scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
  $basePath = rtrim(str_replace('index.php', '', $scriptName), '/');
  $routePrefix = ($basePath === '') ? '' : $basePath;
  $assetPrefix = $routePrefix . '/app/public';
}
// Collect uploaded images
$uploadsDir = __DIR__ . '/../public/uploads';
$uploaded = [];
if (is_dir($uploadsDir)) {
  $files = glob($uploadsDir . '/*.{jpg,jpeg,png,webp,gif}', GLOB_BRACE);
  foreach ($files as $f) {
    $uploaded[] = $assetPrefix . '/uploads/' . basename($f);
  }
}
?>

<div class="page-header">
  <div class="container">
    <div class="gallery-toolbar">
      <h1>Gallery</h1>
      <a class="btn" href="<?php echo htmlspecialchars($routePrefix); ?>/shop">Shop All</a>
    </div>
  </div>
</div>

<main class="gallery-page">
  <div class="container">

  <div class="gallery-grid">
    <?php foreach ($uploaded as $u): ?>
      <figure class="gallery-item">
        <img class="gallery-img" loading="lazy" src="<?php echo htmlspecialchars($u); ?>" alt="Uploaded image">
      </figure>
    <?php endforeach; ?>
    <?php foreach ($PRODUCTS as $p): ?>
      <figure class="gallery-item">
        <img
          class="gallery-img"
          loading="lazy"
          src="<?php echo htmlspecialchars($p['image']); ?>"
          alt="<?php echo htmlspecialchars($p['name']); ?>"
        >
        <div class="overlay">
          <div class="overlay-content">
            <div><?php echo htmlspecialchars($p['name']); ?></div>
            <form method="post" action="<?php echo htmlspecialchars($routePrefix); ?>/cart/add">
              <input type="hidden" name="id" value="<?php echo htmlspecialchars($p['id']); ?>">
              <button type="submit" class="btn" style="padding:6px 12px;font-size:12px">Add</button>
            </form>
          </div>
        </div>
        <figcaption class="gallery-caption">
          <span>UGX <?php echo number_format($p['price']); ?></span>
          <span class="badge"><?php echo htmlspecialchars($p['category']); ?></span>
        </figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
  </div>
</main>
