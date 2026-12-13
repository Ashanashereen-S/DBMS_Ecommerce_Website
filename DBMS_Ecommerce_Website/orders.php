<?php require 'config.php';
$orders=$pdo->query("SELECT o.*,COUNT(oi.id) AS item_count FROM orders o LEFT JOIN order_items oi ON o.id=oi.order_id GROUP BY o.id ORDER BY o.order_date DESC")->fetchAll(); ?>
<!doctype html><html><head><meta charset="utf-8"><title>Order Summary</title><link rel="stylesheet" href="style.css"></head><body>
<header><h1>Order Summary</h1><a href="index.php">Store</a></header><main class="single"><section><table>
<tr><th>Order</th><th>Customer</th><th>Items</th><th>Total</th><th>Date</th></tr>
<?php foreach($orders as $o): ?><tr><td>#<?=$o['id']?></td><td><?=htmlspecialchars($o['customer_name'])?></td><td><?=$o['item_count']?></td><td>₹<?=$o['total_amount']?></td><td><?=$o['order_date']?></td></tr><?php endforeach; ?>
</table></section></main></body></html>
