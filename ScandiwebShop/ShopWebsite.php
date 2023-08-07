<?php

namespace ScandiwebShop;

class ShopWebsite implements \Scandiweb\Website
{
    private ?\Scandiweb\DatabaseTable $productsTable;
    private ?\Scandiweb\DatabaseTable $productAttributesTable;
    private ?\Scandiweb\DatabaseTable $productTypesTable;
    private ?\Scandiweb\DatabaseTable $attributesTable;

    public function __construct()
    {
        $pdo = new \PDO(
            'mysql:host=localhost;dbname=scandiweb;charset=utf8mb4',
            'root',
            ''
        );

        $this->productsTable = new \Scandiweb\DatabaseTable(
            $pdo,
            'product',
            'sku',
            '\ScandiwebShop\Entity\Product',
            [&$this->productAttributesTable, &$this->attributesTable, &$this->productTypesTable]
        );

        $this->productTypesTable = new \Scandiweb\DatabaseTable(
            $pdo,
            'product_type',
            'id',
        );

        $this->attributesTable = new \Scandiweb\DatabaseTable(
            $pdo,
            'attribute',
            'id'
        );

        $this->productAttributesTable = new \Scandiweb\DatabaseTable(
            $pdo,
            'product_attribute',
            'product_id'
        );
    }

    public function getDefaultRoute(): string
    {
        return 'product/list';
    }

    public function getController(string $controllerName): ?object
    {
        $controllers = [
            'product' => new \ScandiwebShop\Controllers\Product(
                $this->productsTable,
                $this->productAttributesTable,
                $this->productTypesTable,
            ),
            'attribute' => new \ScandiwebShop\Controllers\Attribute($this->attributesTable)
        ];

        return $controllers[$controllerName] ?? null;
    }

    public function getLayoutVariables(): array
    {
        return [];
    }
}
