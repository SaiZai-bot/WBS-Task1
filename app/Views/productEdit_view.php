<!-- productEdit_view.php -->
<div class="container mt-5">
    <h2>Edit Product</h2>
    <form action="/product" method="get" class="mt-4">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="<?= $product['price'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="<?= $product['stock'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="/product" class="btn btn-secondary">Cancel</a>
    </form>
</div>
