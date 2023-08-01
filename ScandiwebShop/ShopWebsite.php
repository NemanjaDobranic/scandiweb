<?php

namespace ScandiwebShop;

class ShopWebsite implements \Scandiweb\Website
{

    public function __construct()
    {
        $pdo = new \PDO(
            'mysql:host=localhost;dbname=scandiweb;charset=utf8mb4',
            'root',
            ''
        );
    }

    public function getDefaultRoute(): string
    {
        return 'product/list';
    }

    public function getController(string $controllerName): ?object
    {
        $controllers = [
            'product' => new \ScandiwebShop\Controllers\Product()
        ];

        return $controllers[$controllerName] ?? null;
    }

    public function getLayoutVariables(): array
    {
        return [];
    }
}
