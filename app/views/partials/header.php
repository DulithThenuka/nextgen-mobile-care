<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($data['title']) ? htmlspecialchars($data['title']) . ' - ' : ''; ?><?php echo htmlspecialchars(SITENAME); ?></title>
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/app.css">
</head>
<body>

<header class="site-header">
    <div class="container navbar">
        <a href="<?php echo URLROOT; ?>" class="logo">NextGen <span>Mobile Care</span></a>

        <nav class="nav-links">
            <a href="<?php echo URLROOT; ?>">Home</a>
            <a href="<?php echo URLROOT; ?>/products">Products</a>
            <a href="<?php echo URLROOT; ?>/bookings/create">Book Repair</a>
            <a href="<?php echo URLROOT; ?>/contact">Contact</a>
            <a href="<?php echo URLROOT; ?>/products" class="nav-btn">Shop Now</a>
        </nav>
    </div>
</header>
