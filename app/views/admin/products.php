<?php require APPROOT . '/views/partials/admin_header.php'; ?>

<div class="admin-page-header">
    <div>
        <h1>Manage Products</h1>
        <p>View, add, edit, and manage all products.</p>
    </div>

    <a href="<?php echo URLROOT; ?>/admin/add_product" class="add-btn">+ Add Product</a>
</div>

<div class="products-card">

<?php if (!empty($data['products'])) : ?>

<div class="table-wrap">
<table class="products-table">

<thead>
<tr>
    <th>Product</th>
    <th>Category</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Actions</th>
</tr>
</thead>

<tbody>

<?php foreach ($data['products'] as $product) : ?>

<?php
$stock = (int)($product->stock ?? 0);

if ($stock <= 0) {
    $stockClass = 'badge-stock-out';
    $stockLabel = 'Out of stock';
} elseif ($stock <= 5) {
    $stockClass = 'badge-stock-low';
    $stockLabel = 'Low (' . $stock . ')';
} else {
    $stockClass = 'badge-stock-in';
    $stockLabel = $stock;
}

$imagePath = !empty($product->image)
    ? URLROOT . '/uploads/' . htmlspecialchars($product->image)
    : URLROOT . '/uploads/default.png';
?>

<tr>

<td>
<div class="product-cell">

<div class="product-thumb">
<img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($product->name); ?>">
</div>

<div>
<div class="product-name"><?php echo htmlspecialchars($product->name); ?></div>
<div class="product-desc"><?php echo substr(htmlspecialchars($product->description), 0, 80); ?></div>
</div>

</div>
</td>

<td>
<span class="badge badge-category">
<?php echo htmlspecialchars($product->category ?? 'General'); ?>
</span>
</td>

<td>
<span class="price-text">
LKR <?php echo number_format($product->price, 2); ?>
</span>
</td>

<td>
<span class="badge <?php echo $stockClass; ?>">
<?php echo $stockLabel; ?>
</span>
</td>

<td>
<div class="action-group">
<a href="<?php echo URLROOT; ?>/admin/edit_product/<?php echo (int)$product->id; ?>" class="action-btn edit-btn">Edit</a>
<form action="<?php echo URLROOT; ?>/admin/delete_product/<?php echo (int)$product->id; ?>" method="POST" style="display:inline;margin:0;" onsubmit="return confirm('Delete this product?')">
    <?php echo $this->csrfField(); ?>
    <button type="submit" class="action-btn delete-btn" style="font-family:inherit;cursor:pointer;">Delete</button>
</form>
</div>
</td>

</tr>

<?php endforeach; ?>

</tbody>
</table>
</div>

<?php else : ?>

<div class="empty-state">
<h3>No products found</h3>
<p>Add your first product to start.</p>
</div>

<?php endif; ?>

</div>

<?php require APPROOT . '/views/partials/admin_footer.php'; ?>
