<?php
/**
 * Класс Eshop - основной класс интернет-магазина
 */
class Eshop {
    private static ?PDO $db = null;
    
    /**
     * Инициализация подключения к базе данных
     * @param array $config - массив настроек БД
     */
    public static function init(array $config): void {
        try {
            $dsn = "mysql:host={$config['HOST']};dbname={$config['NAME']};charset=utf8mb4";
            self::$db = new PDO($dsn, $config['USER'], $config['PASS']);
            self::$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception("Ошибка подключения к БД: " . $e->getMessage());
        }
    }
    
    /**
     * Возвращает объект подключения к БД
     * @return PDO
     */
    public static function getDB(): PDO {
        if (self::$db === null) {
            throw new Exception("База данных не инициализирована");
        }
        return self::$db;
    }
    
    // ==================== РАБОТА С КАТАЛОГОМ ====================
    
    /**
     * Добавление товара в каталог
     * @param Book $book - объект книги
     * @return bool
     */
    public static function addItemToCatalog(Book $book): bool {
        try {
            $stmt = self::$db->prepare("CALL spAddItemToCatalog(?, ?, ?, ?)");
            return $stmt->execute([
                $book->title,
                $book->author,
                $book->price,
                $book->pubyear
            ]);
        } catch (PDOException $e) {
            throw new Exception("Ошибка добавления товара: " . $e->getMessage());
        }
    }
    
    /**
     * Получение всех товаров из каталога
     * @return IteratorIterator - итератор объектов Book
     */
    public static function getItemsFromCatalog(): IteratorIterator {
        try {
            $stmt = self::$db->query("CALL spGetCatalog()");
            return new IteratorIterator(new class($stmt) implements Iterator {
                private PDOStatement $stmt;
                private $current;
                private int $key = 0;
                
                public function __construct(PDOStatement $stmt) {
                    $this->stmt = $stmt;
                }
                
                public function current(): Book {
                    return new Book(
                        $this->current['title'],
                        $this->current['author'],
                        (float)$this->current['price'],
                        (int)$this->current['pubyear'],
                        (int)$this->current['id']
                    );
                }
                
                public function next(): void {
                    $this->current = $this->stmt->fetch();
                    $this->key++;
                }
                
                public function key(): int {
                    return $this->key;
                }
                
                public function valid(): bool {
                    return $this->current !== false;
                }
                
                public function rewind(): void {
                    $this->key = 0;
                    $this->current = $this->stmt->fetch();
                }
            });
        } catch (PDOException $e) {
            throw new Exception("Ошибка получения каталога: " . $e->getMessage());
        }
    }
    
    // ==================== РАБОТА С КОРЗИНОЙ ====================
    
    /**
     * Добавление товара в корзину
     * @param int $itemId - ID товара
     * @param int $quantity - количество
     */
    public static function addItemToBasket(int $itemId, int $quantity = 1): void {
        Basket::add($itemId, $quantity);
    }
    
    /**
     * Удаление товара из корзины
     * @param int $itemId - ID товара
     */
    public static function removeItemFromBasket(int $itemId): void {
        Basket::remove($itemId);
    }
    
    /**
     * Получение товаров из корзины
     * @return array - массив объектов Book с количеством
     */
    public static function getItemsFromBasket(): array {
        $basket = Basket::get();
        $itemIds = Basket::getItemIds();
        
        if (empty($itemIds)) {
            return [];
        }
        
        try {
            $ids = implode(',', $itemIds);
            $stmt = self::$db->query("CALL spGetItemsForBasket('$ids')");
            
            $items = [];
            while ($row = $stmt->fetch()) {
                $book = new Book(
                    $row['title'],
                    $row['author'],
                    (float)$row['price'],
                    (int)$row['pubyear'],
                    (int)$row['id']
                );
                $items[] = [
                    'book' => $book,
                    'quantity' => $basket[$row['id']]
                ];
            }
            
            return $items;
        } catch (PDOException $e) {
            throw new Exception("Ошибка получения товаров корзины: " . $e->getMessage());
        }
    }
    
    // ==================== РАБОТА С ЗАКАЗАМИ ====================
    
    /**
     * Сохранение заказа
     * @param Order $order - объект заказа
     * @return bool
     */
    public static function saveOrder(Order $order): bool {
        try {
            self::$db->beginTransaction();
            
            // Сохраняем заказ
            $stmt = self::$db->prepare("CALL spSaveOrder(?, ?, ?, ?, ?)");
            $stmt->execute([
                $order->order_id,
                $order->customer,
                $order->email,
                $order->phone,
                $order->address
            ]);
            
            // Сохраняем позиции заказа
            foreach ($order->items as $itemId => $quantity) {
                if ($itemId !== 'order-id') {
                    $stmt = self::$db->prepare("CALL spSaveOrderedItems(?, ?, ?)");
                    $stmt->execute([
                        $order->order_id,
                        $itemId,
                        $quantity
                    ]);
                }
            }
            
            self::$db->commit();
            
            // Очищаем корзину после успешного заказа
            Basket::clear();
            
            return true;
        } catch (PDOException $e) {
            self::$db->rollBack();
            throw new Exception("Ошибка сохранения заказа: " . $e->getMessage());
        }
    }
    
    /**
     * Получение всех заказов
     * @return IteratorIterator - итератор объектов Order
     */
    public static function getOrders(): IteratorIterator {
        try {
            $stmt = self::$db->query("CALL spGetOrders()");
            return new IteratorIterator(new class($stmt) implements Iterator {
                private PDOStatement $stmt;
                private $current;
                private int $key = 0;
                
                public function __construct(PDOStatement $stmt) {
                    $this->stmt = $stmt;
                }
                
                public function current(): Order {
                    return new Order(
                        $this->current['customer'],
                        $this->current['email'],
                        $this->current['phone'],
                        $this->current['address'],
                        $this->current['order_id'],
                        (int)$this->current['id'],
                        $this->current['created']
                    );
                }
                
                public function next(): void {
                    $this->current = $this->stmt->fetch();
                    $this->key++;
                }
                
                public function key(): int {
                    return $this->key;
                }
                
                public function valid(): bool {
                    return $this->current !== false;
                }
                
                public function rewind(): void {
                    $this->key = 0;
                    $this->current = $this->stmt->fetch();
                }
            });
        } catch (PDOException $e) {
            throw new Exception("Ошибка получения заказов: " . $e->getMessage());
        }
    }
    
    /**
     * Получение позиций заказа
     * @param string $orderId - ID заказа
     * @return array
     */
    public static function getOrderedItems(string $orderId): array {
        try {
            $stmt = self::$db->prepare("CALL spGetOrderedItems(?)");
            $stmt->execute([$orderId]);
            
            $items = [];
            while ($row = $stmt->fetch()) {
                $items[] = [
                    'book' => new Book(
                        $row['title'],
                        $row['author'],
                        (float)$row['price'],
                        (int)$row['pubyear'],
                        (int)$row['item_id']
                    ),
                    'quantity' => (int)$row['quantity']
                ];
            }
            
            return $items;
        } catch (PDOException $e) {
            throw new Exception("Ошибка получения позиций заказа: " . $e->getMessage());
        }
    }
    
    // ==================== РАБОТА С ПОЛЬЗОВАТЕЛЯМИ ====================
    
    /**
     * Добавление пользователя (администратора)
     * @param User $user - объект пользователя
     * @return bool
     */
    public static function userAdd(User $user): bool {
        try {
            $hashedPassword = self::createHash($user->password);
            $stmt = self::$db->prepare("CALL spSaveAdmin(?, ?, ?)");
            return $stmt->execute([
                $user->login,
                $hashedPassword,
                $user->email
            ]);
        } catch (PDOException $e) {
            throw new Exception("Ошибка добавления пользователя: " . $e->getMessage());
        }
    }
    
    /**
     * Проверка существования пользователя
     * @param User $user - объект пользователя
     * @return bool
     */
    public static function userCheck(User $user): bool {
        try {
            $stmt = self::$db->prepare("CALL spGetAdmin(?)");
            $stmt->execute([$user->login]);
            $result = $stmt->fetch();
            
            if ($result) {
                return password_verify($user->password, $result['password']);
            }
            
            return false;
        } catch (PDOException $e) {
            throw new Exception("Ошибка проверки пользователя: " . $e->getMessage());
        }
    }
    
    /**
     * Получение пользователя
     * @param User $user - объект пользователя с логином
     * @return User|null
     */
    public static function userGet(User $user): ?User {
        try {
            $stmt = self::$db->prepare("CALL spGetAdmin(?)");
            $stmt->execute([$user->login]);
            $result = $stmt->fetch();
            
            if ($result) {
                return new User(
                    $result['login'],
                    $result['password'],
                    $result['email'],
                    (int)$result['id'],
                    $result['created']
                );
            }
            
            return null;
        } catch (PDOException $e) {
            throw new Exception("Ошибка получения пользователя: " . $e->getMessage());
        }
    }
    
    /**
     * Создание хеша пароля
     * @param string $password - пароль
     * @return string - хеш пароля
     */
    public static function createHash(string $password): string {
        return password_hash($password, PASSWORD_DEFAULT);
    }
    
    /**
     * Проверка, залогинен ли пользователь
     * @return bool
     */
    public static function isAdmin(): bool {
        return isset($_SESSION['admin']) && $_SESSION['admin'] === true;
    }
    
    /**
     * Логин пользователя
     * @param User $user - объект пользователя
     * @return bool
     */
    public static function logIn(User $user): bool {
        if (self::userCheck($user)) {
            $_SESSION['admin'] = true;
            $_SESSION['login'] = $user->login;
            return true;
        }
        return false;
    }
    
    /**
     * Выход пользователя
     */
    public static function logOut(): void {
        unset($_SESSION['admin']);
        unset($_SESSION['login']);
        session_destroy();
    }
}