-- База данных eshop
DROP DATABASE IF EXISTS eshop;
CREATE DATABASE eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eshop;

-- Таблица каталога товаров
CREATE TABLE catalog (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    pubyear INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица заказов
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(255) UNIQUE NOT NULL,
    customer VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    address TEXT NOT NULL,
    created DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица позиций заказа
CREATE TABLE ordered_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id VARCHAR(255) NOT NULL,
    item_id INT NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (item_id) REFERENCES catalog(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица администраторов
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    created DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Хранимая процедура: добавление товара в каталог
DROP PROCEDURE IF EXISTS spAddItemToCatalog;
DELIMITER //
CREATE PROCEDURE spAddItemToCatalog(
    IN p_title VARCHAR(255),
    IN p_author VARCHAR(255),
    IN p_price DECIMAL(10, 2),
    IN p_pubyear INT
)
BEGIN
    INSERT INTO catalog (title, author, price, pubyear)
    VALUES (p_title, p_author, p_price, p_pubyear);
END//
DELIMITER ;

-- Хранимая процедура: выборка всех товаров из каталога
DROP PROCEDURE IF EXISTS spGetCatalog;
DELIMITER //
CREATE PROCEDURE spGetCatalog()
BEGIN
    SELECT id, title, author, price, pubyear
    FROM catalog
    ORDER BY id;
END//
DELIMITER ;

-- Хранимая процедура: выборка товаров для корзины
DROP PROCEDURE IF EXISTS spGetItemsForBasket;
DELIMITER //
CREATE PROCEDURE spGetItemsForBasket(
    IN p_item_ids TEXT
)
BEGIN
    SET @sql = CONCAT('SELECT id, title, author, price, pubyear FROM catalog WHERE id IN (', p_item_ids, ')');
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
END//
DELIMITER ;

-- Хранимая процедура: сохранение заказа
DROP PROCEDURE IF EXISTS spSaveOrder;
DELIMITER //
CREATE PROCEDURE spSaveOrder(
    IN p_order_id VARCHAR(255),
    IN p_customer VARCHAR(255),
    IN p_email VARCHAR(255),
    IN p_phone VARCHAR(50),
    IN p_address TEXT
)
BEGIN
    INSERT INTO orders (order_id, customer, email, phone, address)
    VALUES (p_order_id, p_customer, p_email, p_phone, p_address);
END//
DELIMITER ;

-- Хранимая процедура: сохранение позиций заказа
DROP PROCEDURE IF EXISTS spSaveOrderedItems;
DELIMITER //
CREATE PROCEDURE spSaveOrderedItems(
    IN p_order_id VARCHAR(255),
    IN p_item_id INT,
    IN p_quantity INT
)
BEGIN
    INSERT INTO ordered_items (order_id, item_id, quantity)
    VALUES (p_order_id, p_item_id, p_quantity);
END//
DELIMITER ;

-- Хранимая процедура: получение всех заказов
DROP PROCEDURE IF EXISTS spGetOrders;
DELIMITER //
CREATE PROCEDURE spGetOrders()
BEGIN
    SELECT id, order_id, customer, email, phone, address, created
    FROM orders
    ORDER BY created DESC;
END//
DELIMITER ;

-- Хранимая процедура: получение позиций заказа
DROP PROCEDURE IF EXISTS spGetOrderedItems;
DELIMITER //
CREATE PROCEDURE spGetOrderedItems(
    IN p_order_id VARCHAR(255)
)
BEGIN
    SELECT oi.id, oi.order_id, oi.item_id, oi.quantity,
           c.title, c.author, c.price, c.pubyear
    FROM ordered_items oi
    INNER JOIN catalog c ON oi.item_id = c.id
    WHERE oi.order_id = p_order_id;
END//
DELIMITER ;

-- Хранимая процедура: сохранение администратора
DROP PROCEDURE IF EXISTS spSaveAdmin;
DELIMITER //
CREATE PROCEDURE spSaveAdmin(
    IN p_login VARCHAR(100),
    IN p_password VARCHAR(255),
    IN p_email VARCHAR(255)
)
BEGIN
    INSERT INTO admins (login, password, email)
    VALUES (p_login, p_password, p_email);
END//
DELIMITER ;

-- Хранимая процедура: получение администратора
DROP PROCEDURE IF EXISTS spGetAdmin;
DELIMITER //
CREATE PROCEDURE spGetAdmin(
    IN p_login VARCHAR(100)
)
BEGIN
    SELECT id, login, password, email, created
    FROM admins
    WHERE login = p_login
    LIMIT 1;
END//
DELIMITER ;

-- Тестовые данные для каталога
INSERT INTO catalog (title, author, price, pubyear) VALUES
('Война и мир', 'Лев Толстой', 1200.00, 1869),
('Преступление и наказание', 'Федор Достоевский', 800.00, 1866),
('Мастер и Маргарита', 'Михаил Булгаков', 950.00, 1967),
('Евгений Онегин', 'Александр Пушкин', 600.00, 1833),
('Анна Каренина', 'Лев Толстой', 1100.00, 1877);
