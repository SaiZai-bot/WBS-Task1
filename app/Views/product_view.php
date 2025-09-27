<!-- product_view.php -->
<div class="container mt-5">
    <h2>View Product</h2>
    <form class="mt-4">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" class="form-control" value="<?= $product['name'] ?>" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" class="form-control" value="<?= $product['price'] ?>" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" class="form-control" value="<?= $product['stock'] ?>" readonly>
        </div>
        <a href="/product" class="btn btn-secondary">Back to Products</a>
    </form>
</div>
