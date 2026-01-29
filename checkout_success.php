<?php
  // Get returned params from Flutterwave (status, tx_ref, transaction_id)
  $status = isset($_GET['status']) ? $_GET['status'] : 'successful';
  $txRef = isset($_GET['tx_ref']) ? $_GET['tx_ref'] : '';
  $txId = isset($_GET['transaction_id']) ? $_GET['transaction_id'] : '';
  $order = isset($_SESSION['last_order']) && is_array($_SESSION['last_order']) ? $_SESSION['last_order'] : [];
  $cart  = isset($order['cart']) ? $order['cart'] : ['items'=>[], 'count'=>0, 'total'=>0.0];
  $customer = isset($order['customer']) ? $order['customer'] : [];
  $amount = isset($order['amount']) ? (float)$order['amount'] : 0.0;
  $currency = isset($order['currency']) ? $order['currency'] : 'UGX';
  // Prefer redirected tx_ref if present
  if ($txRef && (!isset($order['tx_ref']) || $order['tx_ref'] !== $txRef)) {
    $order['tx_ref'] = $txRef;
  }
?>

<main class="container" style="padding:40px 0">
  <h1>Payment Successful</h1>
  <p>Thank you for your purchase. Your order has been received.</p>

  <section class="card" style="margin-top:16px;">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap">
      <div>
        <h2 style="font-size:1.1rem;margin-bottom:6px">Receipt</h2>
        <div style="color:#6b7280;font-size:14px">Transaction Ref: <strong><?php echo htmlspecialchars($order['tx_ref'] ?? $txRef); ?></strong></div>
        <?php if ($txId): ?><div style="color:#6b7280;font-size:14px">Gateway Txn ID: <strong><?php echo htmlspecialchars($txId); ?></strong></div><?php endif; ?>
        <div style="color:#6b7280;font-size:14px">Status: <strong><?php echo htmlspecialchars(ucfirst($status)); ?></strong></div>
        <div style="color:#6b7280;font-size:14px">Date: <strong><?php echo htmlspecialchars(date('Y-m-d H:i')); ?></strong></div>
      </div>
      <button type="button" class="btn" onclick="window.print()">Print Receipt</button>
    </div>

    <hr style="border:none;border-top:1px dashed #e5e7eb;margin:14px 0">

    <div style="display:grid;grid-template-columns: 1fr 1fr; gap:16px">
      <div>
        <h3 style="font-size:1rem;margin-bottom:8px">Customer</h3>
        <p style="margin:0;color:#374151">
          <?php echo htmlspecialchars(($customer['first_name'] ?? '') . ' ' . ($customer['last_name'] ?? '')); ?><br>
          <?php echo htmlspecialchars($customer['email'] ?? ''); ?><br>
          <?php echo htmlspecialchars($customer['phone'] ?? ''); ?>
        </p>
      </div>
      <div style="text-align:right">
        <h3 style="font-size:1rem;margin-bottom:8px">Total Paid</h3>
        <div style="font-size:1.4rem;font-weight:700;color:#111"><?php echo htmlspecialchars($currency); ?> <?php echo number_format($amount ?: ($cart['total'] ?? 0)); ?></div>
      </div>
    </div>

    <div style="margin-top:12px; overflow:auto">
      <table style="width:100%; border-collapse: collapse;">
        <thead>
          <tr style="text-align:left; border-bottom:1px solid #e5e7eb">
            <th style="padding:10px 6px">Item</th>
            <th style="padding:10px 6px">Qty</th>
            <th style="padding:10px 6px">Price</th>
            <th style="padding:10px 6px; text-align:right">Subtotal</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (($cart['items'] ?? []) as $it): ?>
            <tr style="border-bottom:1px solid #f3f4f6">
              <td style="padding:8px 6px; color:#111"><?php echo htmlspecialchars($it['name']); ?></td>
              <td style="padding:8px 6px;"><?php echo (int)($it['qty'] ?? 1); ?></td>
              <td style="padding:8px 6px;">UGX <?php echo number_format($it['price'] ?? 0); ?></td>
              <td style="padding:8px 6px; text-align:right">UGX <?php echo number_format(($it['price'] ?? 0) * ($it['qty'] ?? 1)); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px;font-weight:700">
      <span>Total</span>
      <span>UGX <?php echo number_format($amount ?: ($cart['total'] ?? 0)); ?></span>
    </div>
  </section>

  <p style="margin-top:16px"><a class="btn" href="<?php 
    if (function_exists('route_prefix')) {
      echo htmlspecialchars(route_prefix() . '/');
    } else {
      $scriptName = isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : ''; 
      $basePath = rtrim(str_replace('index.php', '', $scriptName), '/'); 
      echo htmlspecialchars(($basePath === '' ? '' : $basePath) . '/');
    }
  ?>">Return to Home</a></p>
</main>

<style>
  @media print {
    header, footer, .site-header, .site-footer, .back-to-top, .whatsapp-float { display: none !important; }
    .btn { display: none !important; }
    body { background: #fff; }
    .card { box-shadow: none !important; border: 0 !important; }
  }
</style>
