<?php
require 'config.php';
$products = $pdo->query("SELECT p.*, c.category_name FROM products p LEFT JOIN categories c ON p.category_id=c.id ORDER BY p.id")->fetchAll();
$cart = $_SESSION['cart'] ?? [];
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>ShopEasy</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>ShopEasy</h1><p>Simple DBMS E-Commerce Demo</p></header>
<main><section><h2>Products</h2><div class="grid">
<?php foreach($products as $p): ?><article class="card"><span class="tag"><?=htmlspecialchars($p['category_name'] ?? 'General')?></span>
<h3><?=htmlspecialchars($p['product_name'])?></h3><p><?=htmlspecialchars($p['description'] ?? '')?></p>
<strong>₹<?=number_format((float)$p['price'],2)?></strong><p class="muted">Available: <?=$p['stock']?></p>
<form method="post" action="cart.php"><input type="hidden" name="product_id" value="<?=$p['id']?>">
<input type="number" name="quantity" value="1" min="1" max="<?=$p['stock']?>" required>
<button <?=$p['stock']<1?'disabled':''?>>Add to cart</button></form></article><?php endforeach; ?>
</div></section><aside><h2>Shopping Cart</h2>
<?php if(!$cart): ?><p>Your cart is empty.</p><?php else: ?><p><?=count($cart)?> product type(s) in cart.</p><?php endif; ?>
<a class="button" href="cart.php">View Cart / Checkout</a><a href="orders.php">Order Summary</a></aside></main></body></html>
