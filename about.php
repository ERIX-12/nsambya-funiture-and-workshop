<?php
  if (!isset($assetPrefix)) {
    if (function_exists('asset_prefix')) {
      $assetPrefix = asset_prefix();
    } else {
      $scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
      $basePath = rtrim(str_replace('index.php', '', $scriptName), '/');
      $assetPrefix = ($basePath === '' ? '' : $basePath) . '/app/public';
    }
  }
?>

<main class="container" style="padding:56px 0 40px">
  <section class="about-section">
    <div class="about-gallery">
      <div class="about-card main">
        <img src="<?php echo htmlspecialchars($assetPrefix); ?>/assets/images/blog/indoors-bedroom-hotel-flower-valentine.jpg" alt="Quality bedroom setup">
        <div class="about-card-rating" aria-label="4.9 out of 5">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star-half-alt"></i>
          <span>4.9</span>
        </div>
      </div>
      <div class="about-card secondary">
        <img src="<?php echo htmlspecialchars($assetPrefix); ?>/assets/images/blog/indoors-bedroom-hotel-flower-valentine.jpg" alt="Elegant interior">
        <div class="about-mini-card">
          <div class="mini-title">BLOOM</div>
          <div class="mini-price">UGX 350,000</div>
          <div class="mini-cta">Add to cart</div>
        </div>
      </div>
    </div>
    <div class="about-content">
      <p class="eyebrow">Our Story</p>
      <h1 class="about-title">About Us</h1>
      <p class="about-text">We craft modern, comfortable, and durable furniture tailored for Ugandan homes and businesses. From sofas and beds to dining sets and office furniture, every piece blends design and reliability.</p>
      <p class="about-text">Visit our showroom in Nsambya, Kampala to experience the quality first-hand.</p>
      <a class="btn about-btn" href="#map">Visit Showroom</a>
    </div>
  </section>

  <section id="map" class="about-map">
    <h2>Visit Us</h2>
    <p>Find us in Nsambya, Kampala. Use the map below to get directions.</p>
    <div class="map-embed">
      <iframe
        title="Nsambya Furniture Location"
        src="https://www.google.com/maps?q=Nsambya%20Furniture%20Kampala%20Uganda&z=15&output=embed"
        width="600"
        height="450"
        style="border:0;position:absolute;top:0;left:0;width:100%;height:100%;"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </section>
</main>
