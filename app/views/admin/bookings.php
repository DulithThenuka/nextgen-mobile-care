<?php require APPROOT . '/views/partials/admin_header.php'; ?>

<?php
$bookings = $data['bookings'] ?? [];

$totalBookings = count($bookings);
$pendingCount = 0;
$completedCount = 0;

foreach ($bookings as $booking) {
    $statusValue = strtolower(trim($booking->status ?? 'pending'));

    if ($statusValue === 'pending') $pendingCount++;
    if ($statusValue === 'completed') $completedCount++;
}
?>

<div class="admin-page-header">
    <div>
        <h1>Manage Bookings</h1>
        <p>Review repair bookings, update status, and manage service flow.</p>
    </div>

    <div class="summary-badges">
        <span class="summary-badge">Total: <?php echo $totalBookings; ?></span>
        <span class="summary-badge">Pending: <?php echo $pendingCount; ?></span>
        <span class="summary-badge">Completed: <?php echo $completedCount; ?></span>
    </div>
</div>

<div class="bookings-card">

<?php if (!empty($bookings)) : ?>

<div class="table-wrap">
<table class="bookings-table">

<thead>
<tr>
    <th>Customer</th>
    <th>Device</th>
    <th>Service</th>
    <th>Date</th>
    <th>Issue</th>
    <th>Status</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php foreach ($bookings as $booking) : ?>

<?php
$status = strtolower(trim($booking->status ?? 'pending'));

$statusClass = 'badge-pending';

if (in_array($status, ['confirmed','approved'])) {
    $statusClass = 'badge-confirmed';
} elseif ($status === 'completed') {
    $statusClass = 'badge-completed';
} elseif (in_array($status, ['cancelled','rejected'])) {
    $statusClass = 'badge-cancelled';
}

/* Prevent editing after completed */
$isEditable = ($status !== 'completed');

$issue = !empty($booking->issue_description)
    ? $booking->issue_description
    : 'No issue description provided.';

if (strlen($issue) > 100) {
    $issue = substr($issue, 0, 100) . '...';
}
?>

<tr>

<td>
    <div class="customer-name">
        <?php echo htmlspecialchars($booking->customer_name ?? 'Unknown'); ?>
    </div>
    <div class="sub-text"><?php echo htmlspecialchars($booking->email ?? 'No email'); ?></div>
    <div class="sub-text"><?php echo htmlspecialchars($booking->phone ?? 'No phone'); ?></div>
</td>

<td>
    <div class="device-box">
        <div class="customer-name" style="font-size:14px;">
            <?php echo htmlspecialchars($booking->device_model ?? 'Unknown Device'); ?>
        </div>
    </div>
</td>

<td>
    <span class="badge badge-service">
        <?php echo htmlspecialchars($booking->service_type ?? 'Service'); ?>
    </span>
</td>

<td>
    <span class="badge badge-date">
        <?php echo htmlspecialchars($booking->booking_date ?? 'No Date'); ?>
    </span>
</td>

<td>
    <div class="issue-box">
        <?php echo htmlspecialchars($issue); ?>
    </div>
</td>

<td>
    <span class="badge <?php echo $statusClass; ?>">
        <?php echo ucfirst(htmlspecialchars($booking->status ?? 'Pending')); ?>
    </span>
</td>

<td>
    <div class="action-group">

        <a href="<?php echo URLROOT; ?>/admin/view_booking/<?php echo $booking->id; ?>"
           class="action-btn view-btn">
           View
        </a>

        <?php if ($isEditable): ?>

            <a href="<?php echo URLROOT; ?>/admin/edit_booking/<?php echo (int)$booking->id; ?>"
               class="action-btn edit-btn">
               Edit
            </a>

            <form action="<?php echo URLROOT; ?>/admin/delete_booking/<?php echo (int)$booking->id; ?>" method="POST" style="display:inline;margin:0;" onsubmit="return confirm('Delete this booking?')">
                <?php echo $this->csrfField(); ?>
                <button type="submit" class="action-btn delete-btn" style="cursor:pointer;font-family:inherit;">Delete</button>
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
    <h3>No bookings found</h3>
    <p>Customer bookings will appear here.</p>
</div>

<?php endif; ?>

</div>

<?php require APPROOT . '/views/partials/admin_footer.php'; ?>