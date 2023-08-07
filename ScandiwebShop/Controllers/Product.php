<?php

namespace ScandiwebShop\Controllers;

class Product
{

    public function __construct(
        private \Scandiweb\DatabaseTable $productsTable,
        private \Scandiweb\DatabaseTable $productAttributesTable,
        private \Scandiweb\DatabaseTable $productTypesTable,
    ) {
    }

    public function list()
    {
        $products = $this->productsTable->findAll();
        return [
            'template' => 'productList.html.php',
            'title' => 'Product List',
            'variables' => [
                'products' => $products
            ]
        ];
    }

    public function deleteSubmit()
    {
        if (!empty($_POST['product'])) {
            foreach ($_POST['product'] as $sku) {
                $this->productAttributesTable->delete('product_id', $sku);
                $this->productsTable->delete('sku', $sku);
            }
        }

        header('location: /product/list');
    }

    public function new($product = [], $attributes = [], $errors = [])
    {
        $types = $this->productTypesTable->findAll();

        return [
            'template' => 'productNew.html.php',
            'title' => 'Product New',
            'variables' => [
                'types' => $types,
                'product' => $product,
                'attributes' => $attributes,
                'errors' => $errors
            ]
        ];
    }

    public function newSubmit()
    {
        $product = $_POST['product'];
        $attributes =  $_POST['attribute'] ?? [];

        $errors = \ScandiwebShop\Entity\Product::checkFormValidation($product, $attributes);

        if (!empty($errors)) {
            return $this->new($product, $attributes, $errors);
        }

        $product =  $this->productsTable->save($product);
        $product->addAttributes($attributes);

        header('location: /product/list');
    }
}
