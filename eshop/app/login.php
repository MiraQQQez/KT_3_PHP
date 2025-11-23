<?php
// Процесс логина в систему
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем данные из формы
    $login = Cleaner::str($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Создаём объект User
    $user = new User($login, $password);
    
    // Пытаемся залогиниться
    try {
        if (Eshop::logIn($user)) {
            header('Location: /admin');
            exit;
        } else {
            header('Location: /enter?error=1');
            exit;
        }
    } catch (Exception $e) {
        echo 'Ошибка: ' . $e->getMessage();
    }
} else {
    header('Location: /enter');
    exit;
}
