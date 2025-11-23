<?php
// Получаем все заказы
$orders = Eshop::getOrders();
?>
<h1>Поступившие заказы:</h1>
<a href='/admin'>Назад в админку</a>
<hr>
<?php foreach ($orders as $order): 
    // Получаем позиции заказа
    $items = Eshop::getOrderedItems($order->order_id);
    $total = 0;
    $counter = 0;
?>
<h2>Заказ номер: <?= htmlspecialchars($order->order_id) ?></h2>
<p><b>Заказчик</b>: <?= htmlspecialchars($order->customer) ?></p>
<p><b>Email</b>: <?= htmlspecialchars($order->email) ?></p>
<p><b>Телефон</b>: <?= htmlspecialchars($order->phone) ?></p>
<p><b>Адрес доставки</b>: <?= htmlspecialchars($order->address) ?></p>
<p><b>Дата размещения заказа</b>: <?= $order->created ?></p>

<h3>Купленные товары:</h3>
<table>
<tr>
	<th>N п/п</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
	<th>Сумма, руб.</th>
</tr>
<?php foreach ($items as $item):
    $counter++;
    $book = $item['book'];
    $quantity = $item['quantity'];
    $sum = $book->price * $quantity;
    $total += $sum;
?>
<tr>
	<td><?= $counter ?></td>
	<td><?= htmlspecialchars($book->title) ?></td>
	<td><?= htmlspecialchars($book->author) ?></td>
	<td><?= $book->pubyear ?></td>
	<td><?= number_format($book->price, 2, '.', ' ') ?></td>
	<td><?= $quantity ?></td>
	<td><?= number_format($sum, 2, '.', ' ') ?></td>
</tr>
<?php endforeach; ?>
</table>
<p>Всего товаров в заказе на сумму: <?= number_format($total, 2, '.', ' ') ?> руб.</p>
<hr>
<?php endforeach; ?>
