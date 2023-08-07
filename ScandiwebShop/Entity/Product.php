<?php

namespace ScandiwebShop\Entity;

use NumberFormatter;

class Product
{
    public $sku;
    public $product_type_id;
    public $name;
    public $price;
    private $fmt;

    public function __construct(
        private ?\Scandiweb\DatabaseTable $productAttributesTable,
        private ?\Scandiweb\DatabaseTable $attributesTable,
        private ?\Scandiweb\DatabaseTable $productType,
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

    public function addAttributes(array $attributes): void
    {
        $productType = $this->productType->find('id', $this->product_type_id)[0];
        $attribute = $this->attributesTable->find('id', $productType->attribute_id)[0];

        $productAttribute = [
            'product_id' => $this->sku,
            'attribute_id' => $attribute->id,
        ];

        if (strtolower($attribute->name) != 'dimensions') {
            $productAttribute['value'] = $attributes[0];
        } else {
            $productAttribute['value'] = $attributes[0] . 'x' . $attributes[1] . 'x' . $attributes[2];
        }

        $this->productAttributesTable->save($productAttribute);
    }


    public static function checkFormValidation($product, $attributes): array
    {
        $errors = [];

        if (empty($product['sku'])) {
            $errors['sku'] = 'Sku cannot be blank';
        }

        if (empty($product['name'])) {
            $errors['name'] = 'Name cannot be blank';
        }

        if (empty($product['price'])) {
            $errors['price'] = 'Price cannot be blank';
        } else if (!filter_var($product['price'], FILTER_VALIDATE_FLOAT)) {
            $errors['price'] = 'Price must be number';
        }

        if (empty($product['product_type_id'])) {
            $errors['product_type_id'] = 'Product type must be selected';
        } else {
            foreach ($attributes as $attribute) {
                if (empty($attribute)) {
                    $errors['attribute'][] = 'This field is required';
                } else if (!filter_var($attribute, FILTER_VALIDATE_INT)) {
                    $errors['attribute'][] = 'This field  must be number';
                } else {
                    $errors['attribute'][] = null;
                }
            }
        }

        if ((empty(array_filter($errors['attribute'] ?? [],  fn ($a) => $a != null)))) {
            unset($errors['attribute']);
        }

        return $errors;
    }
}
