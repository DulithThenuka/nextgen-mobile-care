<?php require APPROOT . '/views/partials/admin_header.php'; ?>

<?php
$orders = $data['orders'] ?? [];

$totalOrders = count($orders);
$pendingCount = 0;
$approvedCount = 0;
$rejectedCount = 0;

foreach ($orders as $order) {
    $statusValue = strtolower(trim($order->status ?? 'pending'));

    if ($statusValue === 'pending') {
        $pendingCount++;
    } elseif (in_array($statusValue, ['approved', 'confirmed', 'completed'])) {
        $approvedCount++;
    } elseif (in_array($statusValue, ['rejected', 'cancelled'])) {
        $rejectedCount++;
    }
}
?>

<div class="admin-page-header">
    <div>
        <h1>Manage Order Requests</h1>
        <p>Review customer product orders, approve requests, and monitor order status.</p>
    </div>

    <div class="summary-badges">
        <span class="summary-badge">Total: <?php echo $totalOrders; ?></span>
        <span class="summary-badge">Pending: <?php echo $pendingCount; ?></span>
        <span class="summary-badge">Approved: <?php echo $approvedCount; ?></span>
        <span class="summary-badge">Rejected: <?php echo $rejectedCount; ?></span>
    </div>
</div>

<div class="orders-card">

<?php if (!empty($orders)) : ?>

<div class="table-wrap">
<table class="orders-table">

<thead>
<tr>
    <th>Customer</th>
    <th>Product</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Quantity</th>
    <th>Status</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php foreach ($orders as $order) : ?>

<?php
$status = strtolower(trim($order->status ?? 'pending'));

$statusClass = 'badge-pending';

if (in_array($status, ['approved', 'confirmed'])) {
    $statusClass = 'badge-approved';
} elseif ($status === 'completed') {
    $statusClass = 'badge-completed';
} elseif (in_array($status, ['rejected', 'cancelled'])) {
    $statusClass = 'badge-rejected';
}

/* Prevent duplicate actions */
$isPending = ($status === 'pending');

$address = !empty($order->address) ? $order->address : 'No address provided.';
if (strlen($address) > 95) {
    $address = substr($address, 0, 95) . '...';
}
?>

<tr>

<td>
    <div class="customer-name">
        <?php echo htmlspecialchars($order->customer_name ?? 'Unknown'); ?>
    </div>
</td>

<td>
    <div class="product-name">
        <?php echo htmlspecialchars($order->product_name ?? 'Unknown Product'); ?>
    </div>
    <div class="sub-text">
        ID: <?php echo htmlspecialchars($order->product_id ?? 'N/A'); ?>
    </div>
</td>

<td>
    <div class="sub-text">
        <?php echo htmlspecialchars($order->phone ?? 'No phone'); ?>
    </div>
</td>

<td>
    <div class="address-box">
        <?php echo htmlspecialchars($address); ?>
    </div>
</td>

<td>
    <span class="qty-box">
        <?php echo (int)($order->quantity ?? 0); ?>
    </span>
</td>

<td>
    <span class="badge <?php echo $statusClass; ?>">
        <?php echo ucfirst(htmlspecialchars($order->status ?? 'Pending')); ?>
    </span>
</td>

<td>
    <div class="action-group">

        <a href="<?php echo URLROOT; ?>/admin/view_order/<?php echo $order->id; ?>" class="action-btn view-btn">
            View
        </a>

        <?php if ($isPending): ?>

            <form action="<?php echo URLROOT; ?>/admin/approve_order/<?php echo (int)$order->id; ?>" method="POST" style="display:inline;margin:0;" onsubmit="return confirm('Approve this order?')">
                <?php echo $this->csrfField(); ?>
                <button type="submit" class="action-btn approve-btn" style="cursor:pointer;font-family:inherit;">Approve</button>
            </form>

            <form action="<?php echo URLROOT; ?>/admin/reject_order/<?php echo (int)$order->id; ?>" method="POST" style="display:inline;margin:0;" onsubmit="return confirm('Reject this order?')">
                <?php echo $this->csrfField(); ?>
                <button type="submit" class="action-btn reject-btn" style="cursor:pointer;font-family:inherit;">Reject</button>
            </form>

        <?php else: ?>

            <span class="action-btn" style="opacity:0.5;cursor:not-allowed;">
                Completed
            </span>

        <?php endif; ?>

    </div>
</td>

</tr>

<?php endforeach; ?>

</tbody>
</table>
</div>

<?php else : ?>

<div class="empty-state">
    <h3>No order requests found</h3>
    <p>Customer product orders will appear here.</p>
</div>

<?php endif; ?>

</div>

<?php require APPROOT . '/views/partials/admin_footer.php'; ?>