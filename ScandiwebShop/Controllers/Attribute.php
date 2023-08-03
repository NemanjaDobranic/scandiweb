<?php

namespace ScandiwebShop\Controllers;

class Attribute
{
    public function __construct(private \Scandiweb\DatabaseTable $attributesTable)
    {
    }

    public function template($id)
    {
        $attribute = $this->attributesTable->find('id', $id)[0];
        $template = strtolower($attribute->name) . '.html';
        return  $template;
    }
}
