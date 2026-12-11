<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($data['title']) ? htmlspecialchars($data['title']) . ' - ' : ''; ?>NextGen Mobile Care Admin</title>
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/admin.css">
</head>

<body>

<?php $currentPath = $_SERVER['REQUEST_URI'] ?? ''; ?>

<div class="admin-shell">

    <aside class="admin-sidebar">

        <a class="admin-brand" href="<?php echo URLROOT; ?>/admin/dashboard">
            <small>admin panel</small>
            <strong>NextGen Mobile Care</strong>
        </a>

        <nav class="admin-nav">

            <a href="<?php echo URLROOT; ?>/admin/dashboard"
               class="<?php echo strpos($currentPath, '/admin/dashboard') !== false ? 'active' : ''; ?>">
               Dashboard
            </a>

            <a href="<?php echo URLROOT; ?>/admin/products"
               class="<?php echo strpos($currentPath, '/admin/products') !== false || strpos($currentPath, '/admin/add_product') !== false || strpos($currentPath, '/admin/addProduct') !== false || strpos($currentPath, '/admin/edit_product') !== false || strpos($currentPath, '/admin/editProduct') !== false ? 'active' : ''; ?>">
               Products
            </a>

            <a href="<?php echo URLROOT; ?>/admin/bookings"
               class="<?php echo strpos($currentPath, '/admin/bookings') !== false || strpos($currentPath, '/admin/view_booking') !== false || strpos($currentPath, '/admin/edit_booking') !== false ? 'active' : ''; ?>">
               Bookings
            </a>

            <a href="<?php echo URLROOT; ?>/admin/orders"
               class="<?php echo strpos($currentPath, '/admin/orders') !== false || strpos($currentPath, '/admin/view_order') !== false ? 'active' : ''; ?>">
               Orders
            </a>

            <a href="<?php echo URLROOT; ?>/admin/messages"
               class="<?php echo strpos($currentPath, '/admin/messages') !== false ? 'active' : ''; ?>">
               Messages
            </a>

        </nav>

        <div class="admin-sidebar-bottom">
            <a class="btn-secondary" href="<?php echo URLROOT; ?>">View Website</a>
            <form action="<?php echo URLROOT; ?>/admin/logout" method="POST" style="margin:0;">
                <?php echo $this->csrfField(); ?>
                <button type="submit" class="btn-secondary" style="width:100%;font-size:inherit;font-family:inherit;">Logout</button>
            </form>
        </div>

    </aside>

    <main class="admin-content">

        <div class="admin-topbar">
            <div class="admin-topbar-left">
                <h1><?php echo isset($data['title']) ? htmlspecialchars($data['title']) : 'Admin Panel'; ?></h1>
                <p>Manage repairs, products, order requests, and customer messages.</p>
            </div>

            <div class="admin-user-badge">
                Logged in as
                <strong>
                    <?php echo isset($_SESSION['admin_username']) ? htmlspecialchars($_SESSION['admin_username']) : 'Admin'; ?>
                </strong>
            </div>
        </div>

        <div class="admin-page">
