<?php require APPROOT . '/views/partials/admin_header.php'; ?>

<div class="dashboard-hero">
    <div class="dashboard-hero-text">
        <h2>Welcome to your admin dashboard</h2>
        <p>Manage products, track repair bookings, review order requests, and monitor customer activity from one place.</p>
    </div>
    <div class="quick-links">
        <a href="<?php echo URLROOT; ?>/admin/add_product" class="btn-primary">Add Product</a>
        <a href="<?php echo URLROOT; ?>/admin/bookings" class="btn-secondary">View Bookings</a>
        <a href="<?php echo URLROOT; ?>/admin/orders" class="btn-secondary">View Orders</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Products</div>
        <div class="stat-value"><?php echo (int)($data['productCount'] ?? 0); ?></div>
        <div class="stat-sub">Products currently listed in store</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Repair Bookings</div>
        <div class="stat-value"><?php echo (int)($data['bookingCount'] ?? 0); ?></div>
        <div class="stat-sub">All customer repair requests</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Order Requests</div>
        <div class="stat-value"><?php echo (int)($data['orderCount'] ?? 0); ?></div>
        <div class="stat-sub">Orders placed through the website</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Customer Messages</div>
        <div class="stat-value"><?php echo (int)($data['messageCount'] ?? 0); ?></div>
        <div class="stat-sub">Messages received from contact form</div>
    </div>
</div>

<div class="alert-grid">
    <div class="alert-card">
        <h4>Low Stock Products</h4>
        <div class="alert-value"><?php echo (int)($data['lowStockCount'] ?? 0); ?></div>
        <div class="alert-note">Items with stock between 1 and 5</div>
    </div>
    <div class="alert-card">
        <h4>Out of Stock</h4>
        <div class="alert-value"><?php echo (int)($data['outOfStockCount'] ?? 0); ?></div>
        <div class="alert-note">Products that need restocking soon</div>
    </div>
    <div class="alert-card">
        <h4>Total Stock Alerts</h4>
        <div class="alert-value"><?php echo (int)($data['totalStockAlerts'] ?? 0); ?></div>
        <div class="alert-note">Combined low and out of stock alerts</div>
    </div>
</div>

<div class="panels-grid">
    <div class="panel">
        <div class="panel-head">
            <h3>Recent bookings</h3>
            <a href="<?php echo URLROOT; ?>/admin/bookings" class="btn-secondary">See all</a>
        </div>

        <?php if(!empty($data['recentBookings'])): ?>
            <div class="activity-list">
                <?php foreach($data['recentBookings'] as $booking): ?>
                    <div class="activity-item">
                        <strong><?php echo htmlspecialchars($booking->customer_name ?? 'Customer'); ?></strong>
                        <span>
                            <?php echo htmlspecialchars($booking->device_model ?? 'Device'); ?>
                            •
                            <?php echo htmlspecialchars($booking->service_type ?? 'Service'); ?>
                            •
                            <?php echo htmlspecialchars($booking->status ?? 'Pending'); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">No recent bookings found.</div>
        <?php endif; ?>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h3>Stock alerts</h3>
            <a href="<?php echo URLROOT; ?>/admin/products" class="btn-secondary">Manage products</a>
        </div>

        <?php if(!empty($data['lowStockProducts'])): ?>
            <div class="stock-list">
                <?php foreach($data['lowStockProducts'] as $product): ?>
                    <div class="stock-item">
                        <div>
                            <strong><?php echo htmlspecialchars($product->name ?? 'Product'); ?></strong>
                            <small><?php echo htmlspecialchars($product->category ?? 'Category'); ?></small>
                        </div>
                        <div class="stock-badge"><?php echo (int)($product->stock ?? 0); ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">No low stock products right now.</div>
        <?php endif; ?>
    </div>
</div>

<div class="panels-grid">
    <div class="panel">
        <div class="panel-head">
            <h3>Recent orders</h3>
            <a href="<?php echo URLROOT; ?>/admin/orders" class="btn-secondary">See all</a>
        </div>

        <?php if(!empty($data['recentOrders'])): ?>
            <div class="activity-list">
                <?php foreach($data['recentOrders'] as $order): ?>
                    <div class="activity-item">
                        <strong><?php echo htmlspecialchars($order->customer_name ?? 'Customer'); ?></strong>
                        <span>
                            <?php echo htmlspecialchars($order->product_name ?? 'Product'); ?>
                            • Qty: <?php echo (int)($order->quantity ?? 0); ?>
                            • <?php echo htmlspecialchars($order->status ?? 'Pending'); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">No recent orders found.</div>
        <?php endif; ?>
    </div>

    <div class="panel">
        <div class="panel-head">
            <h3>Recent messages</h3>
            <a href="<?php echo URLROOT; ?>/admin/messages" class="btn-secondary">See all</a>
        </div>

        <?php if(!empty($data['recentMessages'])): ?>
            <div class="activity-list">
                <?php foreach($data['recentMessages'] as $message): ?>
                    <div class="activity-item">
                        <strong><?php echo htmlspecialchars($message->name ?? 'Customer'); ?></strong>
                        <span>
                            <?php echo htmlspecialchars($message->subject ?? 'No subject'); ?>
                            •
                            <?php echo htmlspecialchars($message->email ?? 'No email'); ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">No recent messages found.</div>
        <?php endif; ?>
    </div>
</div>

<div class="mini-grid">
    <div class="mini-panel">
        <h3>Booking status summary</h3>
        <?php if(!empty($data['bookingLabels'])): ?>
            <div class="status-list">
                <?php foreach($data['bookingLabels'] as $index => $label): ?>
                    <div class="status-row">
                        <span><?php echo htmlspecialchars($label); ?></span>
                        <strong><?php echo (int)($data['bookingCounts'][$index] ?? 0); ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">No booking status data available.</div>
        <?php endif; ?>
    </div>

    <div class="mini-panel">
        <h3>Order status summary</h3>
        <?php if(!empty($data['orderLabels'])): ?>
            <div class="status-list">
                <?php foreach($data['orderLabels'] as $index => $label): ?>
                    <div class="status-row">
                        <span><?php echo htmlspecialchars($label); ?></span>
                        <strong><?php echo (int)($data['orderCounts'][$index] ?? 0); ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">No order status data available.</div>
        <?php endif; ?>
    </div>

    <div class="mini-panel">
        <h3>Product categories</h3>
        <?php if(!empty($data['categoryLabels'])): ?>
            <div class="status-list">
                <?php foreach($data['categoryLabels'] as $index => $label): ?>
                    <div class="status-row">
                        <span><?php echo htmlspecialchars($label); ?></span>
                        <strong><?php echo (int)($data['categoryCounts'][$index] ?? 0); ?></strong>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">No category data available.</div>
        <?php endif; ?>
    </div>
</div>

<div class="panel" style="margin-top:28px;">
    <div class="panel-head">
        <h3>Monthly activity overview</h3>
    </div>

    <?php if(!empty($data['months'])): ?>
        <div class="chart-wrap">
            <canvas id="monthlyActivityChart"></canvas>
        </div>
    <?php else: ?>
        <div class="empty-state">No monthly activity data available.</div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const monthLabels = <?php echo json_encode($data['months'] ?? []); ?>;
const monthlyBookingCounts = <?php echo json_encode($data['monthlyBookingCounts'] ?? []); ?>;
const monthlyOrderCounts = <?php echo json_encode($data['monthlyOrderCounts'] ?? []); ?>;
const monthlyMessageCounts = <?php echo json_encode($data['monthlyMessageCounts'] ?? []); ?>;

if (document.getElementById('monthlyActivityChart') && monthLabels.length > 0) {
    const ctx = document.getElementById('monthlyActivityChart').getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: monthLabels,
            datasets: [
                {
                    label: 'Bookings',
                    data: monthlyBookingCounts,
                    borderColor: '#38bdf8',
                    backgroundColor: 'rgba(56, 189, 248, 0.15)',
                    tension: 0.35,
                    fill: true
                },
                {
                    label: 'Orders',
                    data: monthlyOrderCounts,
                    borderColor: '#a78bfa',
                    backgroundColor: 'rgba(167, 139, 250, 0.12)',
                    tension: 0.35,
                    fill: true
                },
                {
                    label: 'Messages',
                    data: monthlyMessageCounts,
                    borderColor: '#34d399',
                    backgroundColor: 'rgba(52, 211, 153, 0.12)',
                    tension: 0.35,
                    fill: true
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: {
                    labels: {
                        color: '#cbd5e1'
                    }
                }
            },
            scales: {
                x: {
                    ticks: {
                        color: '#94a3b8'
                    },
                    grid: {
                        color: 'rgba(148, 163, 184, 0.08)'
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#94a3b8',
                        precision: 0
                    },
                    grid: {
                        color: 'rgba(148, 163, 184, 0.08)'
                    }
                }
            }
        }
    });
}
</script>

<?php require APPROOT . '/views/partials/admin_footer.php'; ?>