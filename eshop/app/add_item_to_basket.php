<?php
// Добавление товара в корзину покупателя
if (isset($_GET['id'])) {
    $itemId = Cleaner::uint($_GET['id']);
    Eshop::addItemToBasket($itemId, 1);
}

// Переадресация обратно в каталог
header('Location: /catalog');
exit;