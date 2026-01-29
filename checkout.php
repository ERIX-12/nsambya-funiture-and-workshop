<?php
// Checkout page: collect customer details and trigger Flutterwave payment
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : ['items'=>[], 'count'=>0, 'total'=>0.0];
$amount = isset($cart['total']) ? (float)$cart['total'] : 0.0;
$user = isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : [];
if (function_exists('route_prefix')) {
    $routePrefix = route_prefix();
} else {
    $scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '';
    $basePath = rtrim(str_replace('index.php', '', $scriptName), '/');
    $routePrefix = ($basePath === '') ? '' : $basePath;
}
// Build absolute URLs for Flutterwave redirect
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
$origin = $scheme . '://' . $host;
$successUrl = $origin . $routePrefix . '/checkout/success';
$cancelUrl = $origin . $routePrefix . '/checkout/cancel';
?>

<main class="container" style="padding:40px 0">
  <h1>Checkout</h1>
  <?php if (!defined('FLW_PUBLIC_KEY') || strpos(FLW_PUBLIC_KEY, 'xxxx') !== false): ?>
    <div style="background:#fff3cd;border:1px solid #ffeeba;color:#856404;padding:12px;border-radius:6px;margin-bottom:12px">
      Flutterwave public key is not configured. Please set FLW_PUBLIC_KEY in `app/src/config.php` to your v3 Public Key (format like <code>FLWPUBK_TEST-xxxxxxxxxxxxxxxxxxxxx-X</code>).
    </div>
  <?php endif; ?>
  <?php if (empty($cart['items'])): ?>
    <p>Your cart is empty. <a href="<?php echo htmlspecialchars($routePrefix); ?>/shop">Continue shopping</a>.</p>
  <?php else: ?>
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;align-items:start">
      <form class="checkout-form card"
            data-public-key="<?php echo htmlspecialchars(FLW_PUBLIC_KEY); ?>"
            data-amount="<?php echo number_format($amount, 2, '.', ''); ?>"
            data-currency="<?php echo htmlspecialchars(APP_CURRENCY); ?>"
            data-country="<?php echo htmlspecialchars(APP_COUNTRY); ?>"
            data-success-url="<?php echo htmlspecialchars($successUrl); ?>"
            data-cancel-url="<?php echo htmlspecialchars($cancelUrl); ?>">
        <h2 style="margin-bottom:16px;font-size:1.1rem">Customer Information</h2>
        <?php if (!$user): ?>
          <p style="margin:-6px 0 8px; font-size:13px; color:#6b7280">Have an account? <a href="<?php echo htmlspecialchars($routePrefix); ?>/login?next=<?php echo rawurlencode(($routePrefix?:'') . '/checkout'); ?>">Login to autofill your details</a>.</p>
        <?php else: ?>
          <p style="margin:-6px 0 8px; font-size:13px; color:#6b7280">Signed in as <?php echo htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')); ?>. <span style="opacity:.85">Your details are prefilled.</span></p>
        <?php endif; ?>
        <div class="form-modern">
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="first_name">First name</label>
              <input id="first_name" name="first_name" type="text" required value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="last_name">Last name</label>
              <input id="last_name" name="last_name" type="text" required value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="email">Email</label>
              <input id="email" name="email" type="email" required value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="phone">Phone</label>
              <input id="phone" name="phone" type="tel" required placeholder="e.g. 2567XXXXXXXX" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label" for="address">Address</label>
            <input id="address" name="address" type="text" required value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>">
          </div>
          <hr style="border:none;border-top:1px dashed #e5e7eb;margin:18px 0">
          <h3 style="margin-bottom:10px;font-size:1rem">Payment Method</h3>
          <div class="form-group" role="radiogroup" aria-label="Payment Method">
            <label style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
              <input type="radio" name="payment_method" value="mtn" checked>
              <span>MTN Mobile Money</span>
            </label>
            <div class="method-fields mtn-fields" style="margin:6px 0 12px">
              <label class="form-label" for="mtn_phone">MTN Mobile Number</label>
              <input id="mtn_phone" name="mtn_phone" type="tel" placeholder="e.g. 25677XXXXXXX">
              <div class="hint" style="font-size:12px;color:#6b7280;margin-top:4px">Use your MTN MoMo number. You will receive a PIN prompt on your phone.</div>
            </div>
            <label style="display:flex;align-items:center;gap:8px;margin:10px 0 6px">
              <input type="radio" name="payment_method" value="airtel">
              <span>Airtel Money</span>
            </label>
            <div class="method-fields airtel-fields" style="display:none;margin:6px 0 12px">
              <label class="form-label" for="airtel_phone">Airtel Money Number</label>
              <input id="airtel_phone" name="airtel_phone" type="tel" placeholder="e.g. 25675XXXXXXX">
              <div class="hint" style="font-size:12px;color:#6b7280;margin-top:4px">Use your Airtel Money number. You will receive a PIN prompt on your phone.</div>
            </div>
            <label style="display:flex;align-items:center;gap:8px;margin:10px 0 6px">
              <input type="radio" name="payment_method" value="visa">
              <span>Credit/Debit Card (Visa)</span>
            </label>
            <div class="method-fields visa-fields" style="display:none;margin:6px 0 12px">
              <div class="hint" style="font-size:12px;color:#6b7280">Card details will be entered in a secure popup.</div>
            </div>
          </div>

          <div class="form-actions" style="margin-top:6px; display:flex; gap:10px; flex-wrap:wrap">
          <?php if (!defined('DIRECT_TRANSFER_ONLY') || DIRECT_TRANSFER_ONLY !== true): ?>
            <?php if (defined('PAYMENTS_ENABLED') && PAYMENTS_ENABLED): ?>
              <button type="button" id="payNow" class="btn btn-success">Pay UGX <?php echo number_format($amount); ?></button>
            <?php endif; ?>
            <button type="button" id="payDirect" class="btn btn-outline" title="Pay by direct transfer">Pay via Direct Transfer</button>
            <button type="button" id="simulatePay" class="btn btn-warn" title="Simulate payment (testing)">Simulate Payment</button>
          <?php else: ?>
            <button type="button" id="payDirect" class="btn btn-outline" title="Pay by bank transfer">Pay via Bank Transfer</button>
            <button type="button" id="simulatePay" class="btn btn-warn" title="Simulate payment (testing)">Simulate Payment</button>
          <?php endif; ?>
          <a href="<?php echo htmlspecialchars($routePrefix); ?>/cart" class="btn btn-outline">Back to Cart</a>
        </div>
          <?php if (!defined('DIRECT_TRANSFER_ONLY') || DIRECT_TRANSFER_ONLY !== true): ?>
            <p style="margin-top:6px;color:#666;font-size:0.9rem">We accept MTN Mobile Money, Airtel Money, Visa, and Bank Transfer. For MoMo, approve the prompt on your phone.</p>
          <?php else: ?>
            <p style="margin-top:6px;color:#666;font-size:0.9rem">Choose Mobile Money to get a PIN prompt on your phone, or choose Bank Transfer to see our account details.</p>
          <?php endif; ?>
        </div>
        <hr style="border:none;border-top:1px dashed #e5e7eb;margin:18px 0">
        <h3 style="margin-bottom:10px;font-size:1rem">Delivery Details</h3>
        <form method="post" action="<?php echo htmlspecialchars($routePrefix); ?>/account/update" class="form-modern" style="margin-top:8px">
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="upd_first_name">First name</label>
              <input id="upd_first_name" name="first_name" type="text" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="upd_last_name">Last name</label>
              <input id="upd_last_name" name="last_name" type="text" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="upd_email">Email</label>
              <input id="upd_email" name="email" type="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="upd_phone">Phone</label>
              <input id="upd_phone" name="phone" type="tel" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label" for="upd_address">Address</label>
              <input id="upd_address" name="address" type="text" value="<?php echo htmlspecialchars($user['address'] ?? ''); ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="upd_city">City/Town</label>
              <input id="upd_city" name="city" type="text" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>">
            </div>
          </div>
          <div class="form-actions">
            <button type="submit" class="btn btn-outline">Save Delivery Details</button>
          </div>
        </form>
      </form>

      <aside class="order-summary card">
        <h2 style="margin-bottom:16px;font-size:1.1rem">Order Summary</h2>
        <ul style="list-style:none;padding:0;margin:0">
          <?php foreach ($cart['items'] as $it): ?>
            <li style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid #f3f3f3">
              <div style="display:flex;align-items:center;gap:10px">
                <img src="<?php echo htmlspecialchars($it['image']); ?>" alt="" style="width:56px;height:42px;object-fit:cover;border-radius:8px">
                <div>
                  <strong><?php echo htmlspecialchars($it['name']); ?></strong>
                  <div style="font-size:12px;color:#666">Qty: <?php echo (int)$it['qty']; ?></div>
                </div>
              </div>
              <div>UGX <?php echo number_format($it['price'] * $it['qty']); ?></div>
            </li>
          <?php endforeach; ?>
        </ul>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;font-weight:700">
          <span>Total</span>
          <span>UGX <?php echo number_format($cart['total']); ?></span>
        </div>
      </aside>
    </div>
  <?php endif; ?>
</main>
