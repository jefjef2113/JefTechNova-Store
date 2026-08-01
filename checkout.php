<?php

require 'vendor/autoload.php';
require 'config.php';

\Stripe\Stripe::setApiKey($stripeSecretKey);

$productId = $_GET['product'] ?? null;

if (!$productId) {
    die("Product ID missing.");
}

$product = \Stripe\Product::retrieve($productId);

$prices = \Stripe\Price::all([
    'product' => $productId,
    'limit' => 1
]);

if (count($prices->data) == 0) {
    die("No price found for this product.");
}

$price = $prices->data[0];

$session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],

    'line_items' => [[
        'price' => $price->id,
        'quantity' => 1,
    ]],

    'mode' => 'payment',

    'success_url' => 'http://localhost/stripe-php-app/success.php',

    'cancel_url' => 'http://localhost/stripe-php-app/cancel.php',
]);

header("Location: " . $session->url);
exit;