<?php

$image = "images/default.jpg";

switch($product->name){

    case "Smart Watch":
        $image = "images/smartwatch.jpg";
        break;

    case "Bluetooth Speaker":
        $image = "images/bluetooth-speaker.jpg";
        break;

    case "Webcam HD":
        $image = "images/webcam.jpg";
        break;

    case "Wireless Charger":
        $image = "images/charger.jpg";
        break;

    case "Portable SSD":
        $image = "images/ssd.jpg";
        break;

    case "RGB Headset":
        $image = "images/headset.jpg";
        break;

    case "Laptop Stand":
        $image = "images/laptop-stand.jpg";
        break;

    case "USB-C Hub":
        $image = "images/hub.jpg";
        break;

    case "Gaming Mouse":
        $image = "images/mouse.jpg";
        break;

    case "Mechanical Keyboard":
        $image = "images/keyboard.jpg";
        break;

}

$rating = rand(4,5);
?>

<div class="col-lg-4 col-md-6 mb-4">

<div class="card h-100">

<img
src="<?= $image ?>"
class="card-img-top product-image"
alt="<?= htmlspecialchars($product->name) ?>">

<div class="card-body d-flex flex-column">

<h4>

<?= htmlspecialchars($product->name) ?>

</h4>

<p class="text-muted">

<?= htmlspecialchars($product->description ?? "Premium Technology Product") ?>

</p>

<div class="mb-2">

<?php for($i=1;$i<=5;$i++): ?>

<i class="bi bi-star-fill text-warning"></i>

<?php endfor; ?>

<small class="text-muted">

(<?= number_format($rating + (rand(0,9)/10),1) ?>)

</small>

</div>

<?php if($price): ?>

<div class="price mb-3">

₱<?= number_format(($price->unit_amount/100)*63.69,2) ?>

</div>

<?php endif; ?>

<a
href="checkout.php?product=<?= $product->id ?>"
class="btn btn-primary mt-auto">

<i class="bi bi-cart-fill"></i>

Buy Now

</a>

</div>

</div>

</div>