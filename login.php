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
$next = isset($_GET['next']) ? (string)$_GET['next'] : ($routePrefix . '/checkout');
?>
<div class="page-header" style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url('<?php echo htmlspecialchars($assetPrefix); ?>/assets/images/blog/grey-comfortable-armchair-isolated-white-background.jpg'); background-size: cover; background-position: center;">
  <div class="container">
    <h1>Login</h1>
    <p>Sign in to save your details and delivery address for faster checkout.</p>
  </div>
</div>

<main class="container" style="padding:40px 0">
  <form class="form-modern card" method="post" action="<?php echo htmlspecialchars($routePrefix); ?>/login?next=<?php echo rawurlencode($next); ?>">
    <div class="form-row">
      <div class="form-group">
        <label class="form-label" for="first_name">First name</label>
        <input id="first_name" name="first_name" type="text" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="last_name">Last name</label>
        <input id="last_name" name="last_name" type="text" required>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <input id="email" name="email" type="email" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="phone">Phone</label>
        <input id="phone" name="phone" type="tel" placeholder="e.g. 2567XXXXXXXX" required>
      </div>
    </div>
    <div class="form-group">
      <label class="form-label" for="address">Delivery address</label>
      <input id="address" name="address" type="text" placeholder="Street, Area" required>
    </div>
    <div class="form-group">
      <label class="form-label" for="city">City/Town</label>
      <input id="city" name="city" type="text" placeholder="Kampala" required>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-success">Continue</button>
      <a class="btn btn-outline" href="<?php echo htmlspecialchars($routePrefix); ?>/checkout">Skip for now</a>
    </div>
  </form>
</main>
