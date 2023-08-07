<h1>Product Add</h1>
<input form="newProductForm" type="submit" value="Save">
<hr>

<script>
    window.onload = async () => {
        await switchType();
        populateAttributes(<?= json_encode($attributes ?? [])  ?>, <?= json_encode($errors['attribute'] ?? []) ?>)
    };
</script>

<form id="newProductForm" action="" method="post">
    <label for="sku">SKU</label>
    <input type="text" name="product[sku]" id="sku" value="<?= $product['sku'] ?? '' ?>">
    <span><?= $errors['sku'] ?? '' ?></span>


    <label for="name">Name</label>
    <input type="text" name="product[name]" id="name" value="<?= $product['name'] ?? '' ?>">
    <span><?= $errors['name'] ?? '' ?></span>

    <label for="price">Price</label>
    <input type="text" name="product[price]" id="price" value="<?= $product['price'] ?? '' ?>">
    <span><?= $errors['price'] ?? '' ?></span>


    <label for="switcher">Type Switcher</label>
    <select name="product[product_type_id]" id="switcher" onchange='switchType()'>
        <option disabled selected></option>
        <?php foreach ($types as $type) : ?>
            <option value="<?= $type->id ?>" <?php if ($type->id == ($product['product_type_id'] ?? '')) echo 'selected' ?>>
                <?= $type->name ?>
            </option>
        <?php endforeach; ?>
    </select>
    <span><?= $errors['product_type_id'] ?? '' ?></span>
</form>