<?php
// Получаем товары из корзины
$items = Eshop::getItemsFromBasket();
$total = 0;
$counter = 0;
?>
<p>Вернуться в <a href='/catalog'>каталог</a></p>
<h1>Ваша корзина</h1>
<?php if (empty($items)): ?>
	<p>Корзина пуста</p>
<?php else: ?>
<table>
<tr>
	<th>N п/п</th>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>Количество</th>
	<th>Сумма, руб.</th>
	<th>Удалить</th>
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
	<td>
		<a href="/remove_item_from_basket?id=<?= $book->id ?>">удалить</a>
	</td>
</tr>
<?php endforeach; ?>
</table>

<p>Всего товаров в корзине на сумму: <?= number_format($total, 2, '.', ' ') ?> руб.</p>

<div style="text-align:center">
	<input type="button" value="Оформить заказ!"
                      onclick="location.href='/create_order'" />
</div>
<?php endif; ?>