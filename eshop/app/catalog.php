<?php
// Получаем товары из каталога
$items = Eshop::getItemsFromCatalog();
$basketCount = Basket::getCount();
?>
<h1>Каталог товаров</h1>
<p class='admin'><a href='admin'>админка</a></p>
<p>Товаров в <a href='basket'>корзине</a>: <?= $basketCount ?></p>
<table>
<tr>
	<th>Название</th>
	<th>Автор</th>
	<th>Год издания</th>
	<th>Цена, руб.</th>
	<th>В корзину</th>
</tr>
<?php foreach ($items as $book): ?>
<tr>
	<td><?= htmlspecialchars($book->title) ?></td>
	<td><?= htmlspecialchars($book->author) ?></td>
	<td><?= $book->pubyear ?></td>
	<td><?= number_format($book->price, 2, '.', ' ') ?></td>
	<td>
		<a href="/add_item_to_basket?id=<?= $book->id ?>">в корзину</a>
	</td>
</tr>
<?php endforeach; ?>
</table>