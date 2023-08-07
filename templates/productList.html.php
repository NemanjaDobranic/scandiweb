<h1>Product List</h1>
<input form="productsForm" type="submit" value="Apply">
<button type="button" onclick="checkAllProducts()">Mass Delete Action</button>
<a href="/product/new">New Product</a>
<hr>

<form id="productsForm" action="/product/delete" method="post">
    <?php foreach ($products as $product) : ?>
        <blockquote>
            <input type="checkbox" name="product[]" value="<?= $product->sku ?>">
            <p><?= $product->sku ?></p>
            <p><?= $product->name ?></p>
            <p><?= $product->getPrice() ?></p>
            <p><?= $product->getDetails() ?></p>
        </blockquote>
    <?php endforeach; ?>
</form>