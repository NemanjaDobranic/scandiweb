<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cabin&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/public/shop.css">
    <title><?= $title ?></title>
</head>

<body>
    <main><?= $output ?></main>
    <footer>
        &copy; <?= (new DateTime())->format("Y") ?> scandiweb. All Rights Reserved.
    </footer>
    <script type="text/javascript" src="/public/mainScript.js"></script>
</body>

</html>