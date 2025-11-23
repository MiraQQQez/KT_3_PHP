<?php
// Добавление пользователя (администратора)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем и очищаем данные из формы
    $login = Cleaner::str($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $email = Cleaner::str($_POST['email'] ?? '');
    
    // Создаём объект User
    $user = new User($login, $password, $email);
    
    // Добавляем пользователя
    try {
        if (Eshop::userAdd($user)) {
            header('Location: /admin/create_user?success=1');
            exit;
        } else {
            echo 'Ошибка при добавлении пользователя';
        }
    } catch (Exception $e) {
        echo 'Ошибка: ' . $e->getMessage();
    }
} else {
    header('Location: /admin/create_user');
    exit;
}
