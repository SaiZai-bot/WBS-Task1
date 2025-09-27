<div class="container mt-5">
    <h2>Add New Product</h2>
    <div class="mt-4">
        <div class="mb-3">
            <label for="name" class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" required>
        </div>
        <a href="/product" class="btn btn-success">Add Product</a>
        <a href="/product" class="btn btn-secondary">Cancel</a>
    </div>
</div>
