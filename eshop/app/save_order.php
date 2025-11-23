<?php
// Сохранение заказа
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем и очищаем данные из формы
    $customer = Cleaner::str($_POST['customer'] ?? '');
    $email = Cleaner::str($_POST['email'] ?? '');
    $phone = Cleaner::str($_POST['phone'] ?? '');
    $address = Cleaner::str($_POST['address'] ?? '');
    
    // Получаем корзину и ID заказа
    $basket = Basket::get();
    $orderId = Basket::getOrderId();
    
    // Создаём объект заказа
    $order = new Order(
        $customer,
        $email,
        $phone,
        $address,
        $orderId,
        0,
        '',
        $basket
    );
    
    // Сохраняем заказ
    try {
        if (Eshop::saveOrder($order)) {
            header('Location: /catalog?order=success');
            exit;
        } else {
            echo 'Ошибка при сохранении заказа';
        }
    } catch (Exception $e) {
        echo 'Ошибка: ' . $e->getMessage();
    }
} else {
    header('Location: /create_order');
    exit;
}
