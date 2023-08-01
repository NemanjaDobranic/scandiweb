<?php
include __DIR__ . '/includes/autoload.php';

$uri = strtok(ltrim($_SERVER['REQUEST_URI'], '/'), '?');

$shopWebsite = new \ScandiwebShop\ShopWebsite();
$entryPoint = new \Scandiweb\EntryPoint($shopWebsite);
$entryPoint->run($uri, $_SERVER['REQUEST_METHOD']);
