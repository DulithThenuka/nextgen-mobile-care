<?php require APPROOT . '/views/partials/admin_header.php'; ?>

<div class="admin-form-wrap">

            <div class="info-card">
                <span class="page-badge">Admin Product Management</span>
                <h2>Add New Product</h2>
                <p>
                    Create a new product for your store with name, category, price, stock, description,
                    and product image. This keeps your product catalog professional and easy to manage.
                </p>

                <div class="info-list">
                    <div class="info-item">
                        <h3>Clear Product Details</h3>
                        <p>Add product names, categories, and descriptions so customers can understand items easily.</p>
                    </div>

                    <div class="info-item">
                        <h3>Stock Control</h3>
                        <p>Keep stock counts accurate so customers only order available quantities.</p>
                    </div>

                    <div class="info-item">
                        <h3>Professional Presentation</h3>
                        <p>Use a clear product photo and concise description for the storefront.</p>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <span class="page-badge">Create Product</span>
                <h1>Add Product</h1>
                <p class="form-subtext">Fill in the product details below and save it to your catalog.</p>

                <form action="<?php echo URLROOT; ?>/admin/add_product" method="POST" enctype="multipart/form-data">
                    <?php echo $this->csrfField(); ?>
                    <div class="form-grid">

                        <div class="form-group">
                            <label for="name">Product Name</label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                placeholder="Enter product name"
                                value="<?php echo htmlspecialchars($data['name'] ?? ''); ?>"
                            >
                            <div class="text-error"><?php echo htmlspecialchars($data['name_err'] ?? ''); ?></div>
                        </div>

                        <div class="form-group">
                            <label for="category">Category</label>
                            <input
                                type="text"
                                name="category"
                                id="category"
                                list="category-options"
                                class="form-control"
                                placeholder="Enter category"
                                value="<?php echo htmlspecialchars($data['category'] ?? ''); ?>"
                            >
                            <datalist id="category-options">
                                <option value="Phones">
                                <option value="Accessories">
                                <option value="Tablets">
                                <option value="Smart Watches">
                            </datalist>
                            <div class="text-error"><?php echo htmlspecialchars($data['category_err'] ?? ''); ?></div>
                        </div>

                        <div class="form-group">
                            <label for="price">Price</label>
                            <input
                                type="number"
                                step="0.01"
                                name="price"
                                id="price"
                                class="form-control"
                                placeholder="Enter price"
                                value="<?php echo htmlspecialchars($data['price'] ?? ''); ?>"
                            >
                            <div class="text-error"><?php echo htmlspecialchars($data['price_err'] ?? ''); ?></div>
                        </div>

                        <div class="form-group">
                            <label for="stock">Stock</label>
                            <input
                                type="number"
                                name="stock"
                                id="stock"
                                class="form-control"
                                placeholder="Enter stock quantity"
                                value="<?php echo htmlspecialchars((string)($data['stock'] ?? '')); ?>"
                            >
                            <div class="text-error"><?php echo htmlspecialchars($data['stock_err'] ?? ''); ?></div>
                        </div>

                        <div class="form-group full">
                            <label for="description">Description</label>
                            <textarea
                                name="description"
                                id="description"
                                class="form-control"
                                placeholder="Enter product description"
                            ><?php echo htmlspecialchars($data['description'] ?? ''); ?></textarea>
                            <div class="text-error"><?php echo htmlspecialchars($data['description_err'] ?? ''); ?></div>
                        </div>

                        <div class="form-group full">
                            <label for="image">Product Image</label>
                            <input
                                type="file"
                                name="image"
                                id="image"
                                class="form-control"
                            >
                            <div class="text-error"><?php echo htmlspecialchars($data['image_err'] ?? ''); ?></div>
                        </div>

                    </div>

                    <div class="form-actions">
                        <button type="submit" class="submit-btn">Save Product</button>
                        <a href="<?php echo URLROOT; ?>/admin/products" class="back-btn">Back to Products</a>
                    </div>
                </form>
            </div>

</div>

<?php require APPROOT . '/views/partials/admin_footer.php'; ?>