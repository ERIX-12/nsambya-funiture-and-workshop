<?php
// Order status / receipt view by tx_ref
$txRef = $tx_ref ?? ($txRef ?? ($_GET['tx_ref'] ?? ''));
require_once __DIR__ . '/../src/orders.php';
$order = $txRef ? orders_get_by_ref($txRef) : null;
if (!$order && isset($_SESSION['last_order']) && ($_SESSION['last_order']['tx_ref'] ?? '') === $txRef) {
  $order = $_SESSION['last_order'];
}
$cart  = $order['cart'] ?? ['items'=>[], 'count'=>0, 'total'=>0.0];
$customer = $order['customer'] ?? [];
$verification = $order['verification'] ?? [];
$status = $order['status'] ?? ($verification['status'] ?? '');
$amount = $order['amount'] ?? ($cart['total'] ?? 0);
$currency = $order['currency'] ?? 'UGX';
$orderNumber = $order['order_number'] ?? '';
$txId = $order['transaction_id'] ?? '';
?>
<main class="container" style="padding:40px 0">
  <h1>Order Receipt</h1>
  <?php if (!$order): ?>
    <p>We could not find an order for reference <strong><?php echo htmlspecialchars($txRef); ?></strong>.</p>
  <?php else: ?>
    <section class="card" style="margin-top:16px;">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap">
        <div>
          <h2 style="font-size:1.1rem;margin-bottom:6px">Receipt</h2>
          <?php if ($orderNumber): ?><div style="color:#6b7280;font-size:14px">Order #: <strong><?php echo htmlspecialchars($orderNumber); ?></strong></div><?php endif; ?>
          <div style="color:#6b7280;font-size:14px">Transaction Ref: <strong><?php echo htmlspecialchars($order['tx_ref'] ?? $txRef); ?></strong></div>
          <?php if ($txId): ?><div style="color:#6b7280;font-size:14px">Gateway Txn ID: <strong><?php echo htmlspecialchars($txId); ?></strong></div><?php endif; ?>
          <?php if (!empty($verification)): ?><div style="color:#6b7280;font-size:14px">Verification: <strong><?php echo ($verification['verified']??false)?'Verified':'Unverified'; ?></strong></div><?php endif; ?>
          <div style="color:#6b7280;font-size:14px">Status: <strong><?php echo htmlspecialchars(ucfirst($status ?: 'unknown')); ?></strong></div>
        </div>
        <button type="button" class="btn" onclick="window.print()">Print</button>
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
          <h3 style="font-size:1rem;margin-bottom:8px">Total</h3>
          <div style="font-size:1.4rem;font-weight:700;color:#111"><?php echo htmlspecialchars($currency); ?> <?php echo number_format($amount); ?></div>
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
    </section>
  <?php endif; ?>
</main>
<style>
  @media print { header, footer, .site-header, .site-footer, .back-to-top, .whatsapp-float { display:none!important; } .btn{ display:none!important; } }
</style>
