<?php
// Удаление товара из корзины покупателя
if (isset($_GET['id'])) {
    $itemId = Cleaner::uint($_GET['id']);
    Eshop::removeItemFromBasket($itemId);
}

// Переадресация обратно в корзину
header('Location: /basket');
exit;
