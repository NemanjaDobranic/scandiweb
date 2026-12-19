# Product Catalog

A product management web app written in **plain PHP and MySQL**, with no framework. It has its own small MVC core: a front controller, a router, a generic database table class and PHP templates.

## Features

- **Product list.** All products with SKU, name, price and a type-specific detail.
- **Add product.** A form with validation. Each product type has its own attribute: size in MB for DVDs, weight in kg for books, dimensions in cm for furniture.
- **Dynamic form.** Changing the product type loads the matching fields from the server without reloading the page.
- **Mass delete.** Select several products with checkboxes and delete them in one action.

## Screenshots

### Product list with mass delete

![Product list with mass delete](./screenshots/mass-delete.png)

### Add product

![Add product](./screenshots/add-product.png)

### Form validation

![Form validation](./screenshots/validation.png)

## How it is built

- `index.php` is the single entry point. `.htaccess` rewrites every request to it.
- `Scandiweb\EntryPoint` maps a URL such as `product/list` to a controller and action, and picks the `Submit` variant of the action for `POST` requests.
- `Scandiweb\DatabaseTable` is a generic PDO wrapper with `find`, `findAll`, `save` and `delete`. It returns typed entity objects.
- `ScandiwebShop` holds the application code: the `Product` and `Attribute` controllers and the `Product` entity with its validation.
- Classes are loaded with a PSR-4 style autoloader, with no Composer dependency.

## Tech stack

- PHP 8 (OOP, namespaces, constructor property promotion)
- MySQL through PDO
- Vanilla JavaScript and CSS

## Project structure

```
index.php          front controller
includes/          autoloader
Scandiweb/         framework core: EntryPoint, DatabaseTable, Website interface
ScandiwebShop/     controllers, entity and site configuration
templates/         layout, product list, new product form, attribute fields
public/            JavaScript and CSS
```

## Getting started

Requirements: PHP 8, MySQL and Apache with `mod_rewrite`.

1. Clone the repository into your web root:

   ```bash
   git clone https://github.com/NemanjaDobranic/scandiweb.git
   ```

2. Create a MySQL database named `scandiweb` with the tables `product`, `product_type`, `attribute` and `product_attribute`. The schema is not included in the repository.
3. Set your database credentials in `ScandiwebShop/ShopWebsite.php`.
4. Open the site in the browser. The default route is `product/list`.
