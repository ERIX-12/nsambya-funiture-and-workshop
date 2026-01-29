<div class="page-header" style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url('<?php echo htmlspecialchars(isset($assetPrefix) ? $assetPrefix : ((function_exists('asset_prefix')) ? asset_prefix() : ((isset($_SERVER['SCRIPT_NAME']) ? rtrim(str_replace('index.php', '', $_SERVER['SCRIPT_NAME']), '/') : '') . '/app/public'))); ?>/assets/images/blog/curtain-with-sunlight.jpg'); background-size: cover; background-position: center;">
  <div class="container">
    <h1>Contact</h1>
    <p>We'd love to hear from you. Send us a message and we'll get back to you.</p>
  </div>
</div>

<main class="container" style="padding:40px 0">
  <?php $ok = isset($_GET['ok']) ? (int)$_GET['ok'] : 0; ?>
  <?php if ($ok): ?>
  <div class="alert alert-success" style="margin: 20px 0; padding: 15px; border-radius: 4px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; text-align: center;">
    <strong>✓ Message Sent!</strong> We've received your message and will get back to you soon.
  </div>
  <?php endif; ?>
  <p>We'd love to hear from you. Send us a message and we'll get back to you.</p>
  <form class="form-modern" method="post" action="<?php echo htmlspecialchars(($routePrefix ?? (function_exists('route_prefix') ? route_prefix() : rtrim(str_replace('index.php','',($_SERVER['SCRIPT_NAME']??'')),'/')))); ?>/contact">
    <div class="form-row">
      <div class="form-group">
        <label class="form-label" for="contact_name">Full Name</label>
        <input id="contact_name" type="text" name="name" placeholder="Your Name" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="contact_email">Email</label>
        <input id="contact_email" type="email" name="email" placeholder="you@example.com" required>
      </div>
    </div>
    <div class="form-group">
      <label class="form-label" for="contact_phone">Phone (optional)</label>
      <input id="contact_phone" type="tel" name="phone" placeholder="+256 700 000000">
    </div>
    <div class="form-group">
      <label class="form-label" for="contact_message">Message</label>
      <textarea id="contact_message" name="message" placeholder="How can we help you?" rows="5" required></textarea>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-success">Send Message</button>
      <a href="<?php echo htmlspecialchars($routePrefix ?? (function_exists('route_prefix') ? route_prefix() : rtrim(str_replace('index.php','',($_SERVER['SCRIPT_NAME']??'')),'/'))); ?>/shop" class="btn btn-outline">Browse Products</a>
    </div>
  </form>
</main>
