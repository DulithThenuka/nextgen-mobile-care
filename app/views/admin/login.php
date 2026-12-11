<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - NextGen Mobile Care</title>
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/admin.css">
</head>
<body class="login-body">
    <div class="login-wrap">
        <div class="login-side">
            <span class="badge">Admin area</span>
            <h1>NextGen Mobile Care Control Center</h1>
            <p>Sign in to manage store inventory, repair bookings, customer orders, and support messages.</p>
            <div class="feature-list">
                <div class="feature-item">Manage products and stock</div>
                <div class="feature-item">Track bookings and customer orders</div>
                <div class="feature-item">Check contact messages quickly</div>
            </div>
        </div>

        <div class="login-card">
            <h2>Admin Login</h2>
            <p>Sign in to continue to the NextGen Mobile Care admin panel.</p>

            <?php if (isset($data['error'])): ?>
                <div class="error-box"><?php echo htmlspecialchars($data['error']); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo URLROOT; ?>/admin/login">
                <?php echo $this->csrfField(); ?>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input id="username" type="text" name="username" class="form-control" placeholder="Enter admin username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" class="form-control" placeholder="Enter password" required>
                </div>

                <button type="submit" class="login-btn">Login to Admin Panel</button>
            </form>

            <a class="back-link" href="<?php echo URLROOT; ?>">← Back to website</a>
        </div>
    </div>
</body>
</html>
