<div class="page-header">
  <div class="container">
    <h1>Your Cart</h1>
    <p>Review your items and proceed to checkout.</p>
  </div>
</div>

<main class="cart-page">
  <div class="container">
    <div class="section-title" style="margin-top:20px">
      <h2>Your Cart</h2>
    </div>
    <?php $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : ['items'=>[], 'count'=>0, 'total'=>0]; ?>
    <?php
      $prefix = function_exists('route_prefix') ? route_prefix() : rtrim(str_replace('index.php', '', ($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    ?>
    <?php if (empty($cart['items'])): ?>
      <div class="empty-cart">
        <p>Your cart is empty.</p>
        <a class="btn" href="<?php echo htmlspecialchars($prefix); ?>/shop">Start Shopping</a>
      </div>
    <?php else: ?>
      <form method="post" action="<?php echo htmlspecialchars($prefix); ?>/cart/update" class="cart-form">
        <div class="cart-list">
          <?php foreach ($cart['items'] as $it): ?>
            <div class="cart-item">
              <div class="item-media">
                <img src="<?php echo htmlspecialchars($it['image']); ?>" alt="<?php echo htmlspecialchars($it['name']); ?>">
              </div>
              <div class="item-info">
                <div class="item-name"><?php echo htmlspecialchars($it['name']); ?></div>
                <div class="item-meta">
                  <span class="price">UGX <?php echo number_format($it['price']); ?></span>
                </div>
              </div>
              <div class="item-qty">
                <label for="qty_<?php echo htmlspecialchars($it['id']); ?>">Qty</label>
                <input id="qty_<?php echo htmlspecialchars($it['id']); ?>" type="number" name="qty[<?php echo htmlspecialchars($it['id']); ?>]" value="<?php echo (int)$it['qty']; ?>" min="0">
              </div>
              <div class="item-subtotal">UGX <?php echo number_format($it['price'] * $it['qty']); ?></div>
              <div class="item-actions">
                <button type="submit" class="btn btn-danger" title="Remove item"
                  formaction="<?php echo htmlspecialchars($prefix); ?>/cart/update"
                  onclick="document.getElementById('qty_<?php echo htmlspecialchars($it['id']); ?>').value=0">
                  Remove
                </button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="cart-summary">
          <div class="summary-row">
            <span>Total</span>
            <strong>UGX <?php echo number_format($cart['total']); ?></strong>
          </div>
          <div class="summary-actions">
            <button type="submit" class="btn" formaction="<?php echo htmlspecialchars($prefix); ?>/cart/update">Update Cart</button>
            <button type="submit" class="btn btn-warn" formaction="<?php echo htmlspecialchars($prefix); ?>/cart/clear" formmethod="post">Clear Cart</button>
            <a class="btn btn-success" href="<?php echo htmlspecialchars($prefix); ?>/checkout">Proceed to Checkout</a>
          </div>
        </div>
      </form>
    <?php endif; ?>
  </div>
</main>
