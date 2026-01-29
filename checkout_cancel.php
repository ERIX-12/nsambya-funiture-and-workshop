<main class="container" style="padding:40px 0">
  <h1>Payment Cancelled</h1>
  <p>Your payment was cancelled. You can try again or modify your cart.</p>
  <p>
    <a class="btn" href="<?php 
      if (function_exists('route_prefix')) {
        echo htmlspecialchars(route_prefix() . '/checkout');
      } else {
        $scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''; 
        $basePath = rtrim(str_replace('index.php', '', $scriptName), '/'); 
        echo htmlspecialchars(($basePath === '' ? '' : $basePath) . '/checkout');
      }
    ?>">Try Again</a>
    <a class="btn" style="background:#A0522D" href="<?php 
      if (function_exists('route_prefix')) {
        echo htmlspecialchars(route_prefix() . '/cart');
      } else {
        $scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''; 
        $basePath = rtrim(str_replace('index.php', '', $scriptName), '/'); 
        echo htmlspecialchars(($basePath === '' ? '' : $basePath) . '/cart');
      }
    ?>">Back to Cart</a>
  </p>
</main>
