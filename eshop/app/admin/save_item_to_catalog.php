<?php
// Добавление товара в каталог
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем и очищаем данные из формы
    $title = Cleaner::str($_POST['title'] ?? '');
    $author = Cleaner::str($_POST['author'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $pubyear = Cleaner::uint($_POST['pubyear'] ?? 0);
    
    // Создаём объект Book
    $book = new Book($title, $author, $price, $pubyear);
    
    // Добавляем в каталог
    try {
        if (Eshop::addItemToCatalog($book)) {
            header('Location: /admin/add_item_to_catalog?success=1');
            exit;
        } else {
            echo 'Ошибка при добавлении товара';
        }
    } catch (Exception $e) {
        echo 'Ошибка: ' . $e->getMessage();
    }
} else {
    header('Location: /admin/add_item_to_catalog');
    exit;
}