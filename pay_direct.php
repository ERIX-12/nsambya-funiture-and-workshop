<?php
require_once __DIR__ . '/../src/orders.php';
require_once __DIR__ . '/../src/config.php';
require_once __DIR__ . '/../src/helpers.php';

$txRef = $tx_ref ?? ($txRef ?? ($_GET['tx_ref'] ?? ''));
$order = $txRef ? orders_get_by_ref($txRef) : null;
$routePrefix = route_prefix();
$amount = $order['amount'] ?? ($order['cart']['total'] ?? 0);
$currency = $order['currency'] ?? (defined('APP_CURRENCY') ? APP_CURRENCY : 'UGX');
$customer = $order['customer'] ?? [];

$bankName   = defined('DIRECT_BANK_NAME') ? DIRECT_BANK_NAME : '';
$acctName   = defined('DIRECT_BANK_ACCOUNT_NAME') ? DIRECT_BANK_ACCOUNT_NAME : '';
$acctNumber = defined('DIRECT_BANK_ACCOUNT_NUMBER') ? DIRECT_BANK_ACCOUNT_NUMBER : '';
$mmName     = defined('DIRECT_MM_NAME') ? DIRECT_MM_NAME : '';
$mmNumber   = defined('DIRECT_MM_NUMBER') ? DIRECT_MM_NUMBER : '';

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<main class="container" style="padding:40px 0">
  <h1>Pay via Direct Transfer</h1>
  <?php if (!$order): ?>
    <p>We couldn't find the order for this transfer. Please return to the cart.</p>
    <p><a class="btn" href="<?php echo h($routePrefix); ?>/cart">Back to Cart</a></p>
  <?php else: ?>
    <div class="card" style="margin-top:12px;">
      <h2 style="font-size:1.1rem; margin-bottom:6px;">Order Reference</h2>
      <p style="margin:0; color:#374151">Transaction Ref: <strong><?php echo h($order['tx_ref']); ?></strong></p>
      <p style="margin:0; color:#374151">Total Amount: <strong><?php echo h($currency); ?> <?php echo number_format((float)$amount); ?></strong></p>
    </div>

    <section class="card" style="margin-top:16px;">
      <h2 style="font-size:1.1rem; margin-bottom:10px;">Option 1: Mobile Money</h2>
      <?php if ($mmNumber !== ''): ?>
        <p>Send a Mobile Money payment to:</p>
        <ul>
          <?php if ($mmName): ?><li><strong>Name:</strong> <?php echo h($mmName); ?></li><?php endif; ?>
          <li><strong>Number:</strong> <?php echo h($mmNumber); ?></li>
          <li><strong>Amount:</strong> <?php echo h($currency); ?> <?php echo number_format((float)$amount); ?></li>
          <li><strong>Reference:</strong> <?php echo h($order['tx_ref']); ?></li>
        </ul>
      <?php else: ?>
        <p style="color:#6b7280">Mobile Money details not configured. Please contact us.</p>
      <?php endif; ?>
    </section>

    <section class="card" style="margin-top:16px;">
      <h2 style="font-size:1.1rem; margin-bottom:10px;">Option 2: Bank Transfer</h2>
      <?php if ($bankName && $acctNumber): ?>
        <p>Make a bank transfer to the account below:</p>
        <ul>
          <li><strong>Bank:</strong> <?php echo h($bankName); ?></li>
          <?php if ($acctName): ?><li><strong>Account Name:</strong> <?php echo h($acctName); ?></li><?php endif; ?>
          <li><strong>Account Number:</strong> <?php echo h($acctNumber); ?></li>
          <li><strong>Amount:</strong> <?php echo h($currency); ?> <?php echo number_format((float)$amount); ?></li>
          <li><strong>Reference:</strong> <?php echo h($order['tx_ref']); ?></li>
        </ul>
      <?php else: ?>
        <p style="color:#6b7280">Bank details not configured. Please contact us.</p>
      <?php endif; ?>
    </section>

    <section class="card" style="margin-top:16px;">
      <h2 style="font-size:1.1rem; margin-bottom:10px;">After Payment</h2>
      <p>After you make the transfer, please keep your confirmation message or slip. You can view your receipt anytime here:</p>
      <p><a class="btn btn-outline" href="<?php echo h($routePrefix); ?>/order/<?php echo rawurlencode($order['tx_ref']); ?>">View Receipt</a></p>
      <p>We will verify and update your order status. If you need help, contact support.</p>
    </section>

    <div style="margin-top:16px; display:flex; gap:10px; flex-wrap:wrap;">
      <a class="btn" href="<?php echo h($routePrefix); ?>/shop">Continue Shopping</a>
      <a class="btn btn-outline" href="<?php echo h($routePrefix); ?>/">Home</a>
    </div>
  <?php endif; ?>
</main>
