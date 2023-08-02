<?php

namespace ScandiwebShop\Entity;

use NumberFormatter;

class Product
{
    public $sku;
    public $product_type_id;
    public $name;
    private $price;
    private $fmt;

    public function __construct(
        private ?\Scandiweb\DatabaseTable $productTypesTable,
        private ?\Scandiweb\DatabaseTable $productAttributesTable,
        private ?\Scandiweb\DatabaseTable $attributesTable,
    ) {
        $this->fmt = new NumberFormatter('de', NumberFormatter::CURRENCY);
    }

    public function getPrice()
    {
        return $this->fmt->formatCurrency($this->price, 'USD');
    }

    public function getDetails()
    {
        $productAttribute = $this->productAttributesTable->find('product_id', $this->sku)[0];
        $attribute = $this->attributesTable->find('id', $productAttribute->attribute_id)[0];

        return  $attribute->name . ': ' .
            $productAttribute->value . ' ' .
            $attribute->unit;
    }
}
