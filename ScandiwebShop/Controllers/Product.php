<?php

namespace ScandiwebShop\Controllers;

class Product
{
    public function __construct(
        private \Scandiweb\DatabaseTable $productsTable,
        private \Scandiweb\DatabaseTable $productAttributesTable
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
}
