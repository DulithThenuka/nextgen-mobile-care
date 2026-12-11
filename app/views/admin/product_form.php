<?php require APPROOT . '/views/partials/admin_header.php'; ?>

<div class="admin-form-page">
    <div class="admin-form-card">
        <h1>Edit Product</h1>

        <?php if (!empty($data['errors'])): ?>
            <div style="padding:12px 14px;border-radius:12px;background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.25);color:#fecaca;margin-bottom:18px;">
                <?php foreach ($data['errors'] as $err): ?>
                    <div><?php echo htmlspecialchars($err); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo URLROOT; ?>/admin/editProduct/<?php echo (int)$product->id; ?>" method="POST" enctype="multipart/form-data">
            <?php echo $this->csrfField(); ?>

            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($product->name); ?>" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" required><?php echo htmlspecialchars($product->description); ?></textarea>
            </div>

            <div class="form-group">
                <label>Price (LKR)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo htmlspecialchars($product->price); ?>" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category" class="form-control" required>
                    <option value="Phones" <?php echo $product->category == 'Phones' ? 'selected' : ''; ?>>Phones</option>
                    <option value="Accessories" <?php echo $product->category == 'Accessories' ? 'selected' : ''; ?>>Accessories</option>
                    <option value="Tablets" <?php echo $product->category == 'Tablets' ? 'selected' : ''; ?>>Tablets</option>
                    <option value="Smart Watches" <?php echo $product->category == 'Smart Watches' ? 'selected' : ''; ?>>Smart Watches</option>
                </select>
            </div>

            <div class="form-group">
                <label>Stock Quantity</label>
                <input type="number" name="stock" class="form-control" min="0" value="<?php echo htmlspecialchars($product->stock); ?>" required>
            </div>

            <div class="form-group">
                <label>Change Product Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <?php if (!empty($product->image)) : ?>
                <div class="current-image">
                    <p style="margin-bottom:8px;">Current Image:</p>
                    <img src="<?php echo URLROOT; ?>/uploads/<?php echo htmlspecialchars($product->image); ?>" alt="Current Product Image">
                </div>
            <?php endif; ?>

            <button type="submit" class="btn-submit">Update Product</button>
        </form>
    </div>
</div>

<?php require APPROOT . '/views/partials/admin_footer.php'; ?>