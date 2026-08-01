<?php
require 'vendor/autoload.php';
require 'config.php';

\Stripe\Stripe::setApiKey($stripeSecretKey);

$products = \Stripe\Product::all([
    'active' => true,
    'limit' => 20
]);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>JefTechNova Store</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<?php include 'includes/navbar.php'; ?>

<?php include 'includes/hero.php'; ?>

<div class="container py-5" id="products">

    <h2 class="text-center mb-5">

        <i class="bi bi-bag-fill text-primary"></i>

        Featured Products

    </h2>

    <div class="row">

        <?php foreach($products->data as $product): ?>

            <?php

            $prices = \Stripe\Price::all([
                'product' => $product->id,
                'limit' => 1
            ]);

            $price = $prices->data[0] ?? null;

            include 'includes/product-card.php';

            ?>

        <?php endforeach; ?>

    </div>

</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="js/app.js"></script>

</body>

</html>