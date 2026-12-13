<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['product_id'])) {
 $id=(int)$_POST['product_id']; $qty=max(1,(int)$_POST['quantity']);
 $q=$pdo->prepare("SELECT stock FROM products WHERE id=?");$q->execute([$id]);$p=$q->fetch();
 if($p && $qty<=$p['stock']) $_SESSION['cart'][$id]=($_SESSION['cart'][$id]??0)+$qty;
 header('Location: cart.php');exit;
}
$cart=$_SESSION['cart']??[];$items=[];$total=0;
if($cart){$ids=array_keys($cart);$marks=implode(',',array_fill(0,count($ids),'?'));
 $q=$pdo->prepare("SELECT * FROM products WHERE id IN ($marks)");$q->execute($ids);
 foreach($q->fetchAll() as $p){$qty=$cart[$p['id']];$p['quantity']=$qty;$p['line_total']=$qty*$p['price'];$total+=$p['line_total'];$items[]=$p;}}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Your Cart</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Your Cart</h1><a href="index.php">Continue shopping</a></header><main class="single"><section>
<?php if(!$items): ?><p>Your cart is empty.</p><?php else: ?>
<table><tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
<?php foreach($items as $i): ?><tr><td><?=htmlspecialchars($i['product_name'])?></td><td><?=$i['quantity']?></td><td>₹<?=$i['price']?></td><td>₹<?=number_format($i['line_total'],2)?></td></tr><?php endforeach; ?>
</table><h3>Total: ₹<?=number_format($total,2)?></h3>
<form method="post" action="checkout.php"><input name="customer_name" placeholder="Your name" required>
<input type="email" name="customer_email" placeholder="Email address" required><button>Place Order</button></form>
<?php endif; ?></section></main></body></html>
