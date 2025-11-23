<?php
/**
 * Класс Order - представляет заказ
 */
class Order {
    public int $id;
    public string $order_id;
    public string $customer;
    public string $email;
    public string $phone;
    public string $address;
    public string $created;
    public array $items; // массив товаров в заказе
    
    /**
     * Конструктор класса Order
     */
    public function __construct(
        string $customer = '',
        string $email = '',
        string $phone = '',
        string $address = '',
        string $order_id = '',
        int $id = 0,
        string $created = '',
        array $items = []
    ) {
        $this->customer = $customer;
        $this->email = $email;
        $this->phone = $phone;
        $this->address = $address;
        $this->order_id = $order_id;
        $this->id = $id;
        $this->created = $created;
        $this->items = $items;
    }
}
