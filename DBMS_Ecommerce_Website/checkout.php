<?php
require 'config.php';
if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_SESSION['cart'])){header('Location: cart.php');exit;}
$name=trim($_POST['customer_name']??'');$email=trim($_POST['customer_email']??'');
if($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL)) exit('Please enter a valid name and email.');
try{
 $pdo->beginTransaction();$cart=$_SESSION['cart'];$total=0;$rows=[];
 $check=$pdo->prepare("SELECT * FROM products WHERE id=? FOR UPDATE");
 foreach($cart as $id=>$qty){$check->execute([(int)$id]);$p=$check->fetch();
  if(!$p || $qty<1 || $p['stock']<$qty) throw new Exception('Insufficient stock for one of the products.');
  $total += $p['price']*$qty;$rows[]=[$p,(int)$qty];}
 $q=$pdo->prepare("INSERT INTO orders(customer_name,customer_email,total_amount) VALUES(?,?,?)");
 $q->execute([$name,$email,$total]);$orderId=(int)$pdo->lastInsertId();
 $item=$pdo->prepare("INSERT INTO order_items(order_id,product_id,quantity,unit_price) VALUES(?,?,?,?)");
 $stock=$pdo->prepare("UPDATE products SET stock=stock-? WHERE id=?");
 foreach($rows as [$p,$qty]){$item->execute([$orderId,$p['id'],$qty,$p['price']]);$stock->execute([$qty,$p['id']]);}
 $pdo->commit();unset($_SESSION['cart']);
 echo '<!doctype html><html><head><link rel="stylesheet" href="style.css"></head><body><main class="single"><section><h1>Order placed!</h1><p>Your order number is #'.htmlspecialchars((string)$orderId).'</p><p>Total: ₹'.number_format($total,2).'</p><a href="index.php">Back to store</a></section></main></body></html>';
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();echo 'Order could not be placed: '.htmlspecialchars($e->getMessage());}
