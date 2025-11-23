<?php
/**
 * Класс Basket - управление корзиной покупателя
 */
class Basket {
    private static array $basket = [];
    private const COOKIE_NAME = 'eshop';
    private const COOKIE_LIFETIME = 86400 * 30; // 30 дней
    
    /**
     * Инициализация корзины
     * Либо создаёт корзину, если её нет, либо зачитывает из cookie
     */
    public static function init(): void {
        if (isset($_COOKIE[self::COOKIE_NAME])) {
            self::read();
        } else {
            self::create();
        }
    }
    
    /**
     * Создаёт новую корзину
     */
    public static function create(): void {
        self::$basket = ['order-id' => self::generateOrderId()];
        self::save();
    }
    
    /**
     * Читает корзину из cookie
     */
    public static function read(): void {
        if (isset($_COOKIE[self::COOKIE_NAME])) {
            $data = json_decode($_COOKIE[self::COOKIE_NAME], true);
            self::$basket = is_array($data) ? $data : ['order-id' => self::generateOrderId()];
        }
    }
    
    /**
     * Сохраняет корзину в cookie
     */
    public static function save(): void {
        setcookie(
            self::COOKIE_NAME,
            json_encode(self::$basket),
            time() + self::COOKIE_LIFETIME,
            '/'
        );
    }
    
    /**
     * Добавляет товар в корзину
     * @param int $itemId - ID товара
     * @param int $quantity - количество (по умолчанию 1)
     */
    public static function add(int $itemId, int $quantity = 1): void {
        if (isset(self::$basket[$itemId])) {
            self::$basket[$itemId] += $quantity;
        } else {
            self::$basket[$itemId] = $quantity;
        }
        self::save();
    }
    
    /**
     * Удаляет товар из корзины
     * @param int $itemId - ID товара
     */
    public static function remove(int $itemId): void {
        if (isset(self::$basket[$itemId])) {
            unset(self::$basket[$itemId]);
            self::save();
        }
    }
    
    /**
     * Возвращает содержимое корзины
     * @return array
     */
    public static function get(): array {
        return self::$basket;
    }
    
    /**
     * Возвращает ID заказа
     * @return string
     */
    public static function getOrderId(): string {
        return self::$basket['order-id'] ?? '';
    }
    
    /**
     * Очищает корзину
     */
    public static function clear(): void {
        self::$basket = ['order-id' => self::generateOrderId()];
        self::save();
    }
    
    /**
     * Генерирует уникальный ID заказа
     * @return string
     */
    private static function generateOrderId(): string {
        return uniqid('order_', true);
    }
    
    /**
     * Возвращает количество товаров в корзине (без учёта order-id)
     * @return int
     */
    public static function getCount(): int {
        $count = 0;
        foreach (self::$basket as $key => $value) {
            if ($key !== 'order-id') {
                $count += $value;
            }
        }
        return $count;
    }
    
    /**
     * Возвращает массив ID товаров в корзине
     * @return array
     */
    public static function getItemIds(): array {
        $ids = [];
        foreach (self::$basket as $key => $value) {
            if ($key !== 'order-id') {
                $ids[] = $key;
            }
        }
        return $ids;
    }
}
