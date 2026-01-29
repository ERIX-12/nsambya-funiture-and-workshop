<?php
require_once __DIR__ . '/../src/orders.php';
require_once __DIR__ . '/../src/helpers.php';
$orders = orders_read();

// Filters
$statusFilter = isset($_GET['status']) ? trim($_GET['status']) : '';
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
if ($statusFilter !== '') {
  $orders = array_values(array_filter($orders, function($o) use ($statusFilter){ return strcasecmp($o['status'] ?? '', $statusFilter) === 0; }));
}
if ($q !== '') {
  $qL = strtolower($q);
  $orders = array_values(array_filter($orders, function($o) use ($qL){
    $hay = strtolower(($o['order_number'] ?? '') . ' ' . ($o['tx_ref'] ?? '') . ' ' . (($o['customer']['email'] ?? '')));
    return strpos($hay, $qL) !== false;
  }));
}

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
$routePrefix = route_prefix();
?>
<main class="container" style="padding:40px 0">
  <h1>Orders</h1>

  <form method="get" action="<?php echo h($routePrefix); ?>/admin/orders" style="display:flex; gap:10px; align-items:center; margin:10px 0 16px; flex-wrap:wrap">
    <input type="text" name="q" value="<?php echo h($q); ?>" placeholder="Search order #, ref or email" style="padding:8px 10px; border:1px solid #e5e7eb; border-radius:8px; min-width:260px">
    <select name="status" style="padding:8px 10px; border:1px solid #e5e7eb; border-radius:8px;">
      <option value="">All statuses</option>
      <?php foreach (['initiated','successful','pending','failed','cancelled','unknown'] as $s): ?>
        <option value="<?php echo h($s); ?>" <?php echo ($statusFilter===$s?'selected':''); ?>><?php echo ucfirst($s); ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Filter</button>
  </form>

  <div style="overflow:auto">
    <table style="width:100%; border-collapse: collapse; background:#fff; border:1px solid #eee;">
      <thead>
        <tr style="background:#f9fafb; text-align:left">
          <th style="padding:10px 8px; border-bottom:1px solid #eee">Order #</th>
          <th style="padding:10px 8px; border-bottom:1px solid #eee">Tx Ref</th>
          <th style="padding:10px 8px; border-bottom:1px solid #eee">Status</th>
          <th style="padding:10px 8px; border-bottom:1px solid #eee">Customer</th>
          <th style="padding:10px 8px; border-bottom:1px solid #eee">Total</th>
          <th style="padding:10px 8px; border-bottom:1px solid #eee">Updated</th>
          <th style="padding:10px 8px; border-bottom:1px solid #eee">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($orders)): ?>
          <tr><td colspan="7" style="padding:16px; color:#6b7280">No orders found.</td></tr>
        <?php else: ?>
          <?php foreach ($orders as $o): ?>
            <?php
              $cust = $o['customer'] ?? [];
              $total = $o['amount'] ?? ($o['cart']['total'] ?? 0);
              $cur = $o['currency'] ?? 'UGX';
              $updated = $o['updated_at'] ?? ($o['saved_at'] ?? '');
            ?>
            <tr>
              <td style="padding:10px 8px; border-bottom:1px solid #f2f2f2;"><strong><?php echo h($o['order_number'] ?? ''); ?></strong></td>
              <td style="padding:10px 8px; border-bottom:1px solid #f2f2f2;"><?php echo h($o['tx_ref'] ?? ''); ?></td>
              <td style="padding:10px 8px; border-bottom:1px solid #f2f2f2;"><?php echo ucfirst(h($o['status'] ?? '')); ?></td>
              <td style="padding:10px 8px; border-bottom:1px solid #f2f2f2;"><?php echo h(($cust['first_name'] ?? '') . ' ' . ($cust['last_name'] ?? '')); ?><div style="color:#6b7280; font-size:12px"><?php echo h($cust['email'] ?? ''); ?></div></td>
              <td style="padding:10px 8px; border-bottom:1px solid #f2f2f2; font-weight:600;"><?php echo h($cur); ?> <?php echo number_format((float)$total); ?></td>
              <td style="padding:10px 8px; border-bottom:1px solid #f2f2f2; color:#6b7280; font-size:12px;"><?php echo h($updated); ?></td>
              <td style="padding:10px 8px; border-bottom:1px solid #f2f2f2;">
                <div style="display:flex; gap:8px; flex-wrap:wrap">
                  <a class="btn btn-outline" href="<?php echo h($routePrefix); ?>/order/<?php echo rawurlencode($o['tx_ref'] ?? ''); ?>">View</a>
                  <?php 
                    $st = strtolower($o['status'] ?? '');
                    if (in_array($st, ['awaiting_transfer','pending','unknown'])): 
                  ?>
                    <form method="post" action="<?php echo h($routePrefix); ?>/admin/orders/<?php echo rawurlencode($o['tx_ref'] ?? ''); ?>/mark-paid" onsubmit="return confirm('Mark this order as paid?');">
                      <button class="btn" type="submit">Mark as Paid</button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</main>
