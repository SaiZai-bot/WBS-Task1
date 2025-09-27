<div class="container mt-5">
    <h2 class="mb-4">Products</h2>
    <a href="/product/add" class="btn btn-primary mb-3">
        <span class="material-symbols-outlined">add</span>
        <span class="align-top">Add Product</span>
    </a>

    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= $product['id'] ?></td>
                <td><?= $product['name'] ?></td>
                <td>₱<?= number_format($product['price'], 2) ?></td>
                <td><?= $product['stock'] ?></td>
                <td>
                    <a href="/product/view/<?= $product['id'] ?>" class="btn btn-info btn-sm"> <span class="material-symbols-outlined" >visibility</span>

                    </a>
                    <a href="/product/edit/<?= $product['id'] ?>" class="btn btn-warning btn-sm"><span class="material-symbols-outlined">edit</span>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
