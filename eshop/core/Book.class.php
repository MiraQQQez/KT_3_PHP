<?php
/**
 * Класс Book - представляет книгу в каталоге
 */
class Book {
    public int $id;
    public string $title;
    public string $author;
    public float $price;
    public int $pubyear;
    
    /**
     * Конструктор класса Book
     */
    public function __construct(
        string $title = '',
        string $author = '',
        float $price = 0.0,
        int $pubyear = 0,
        int $id = 0
    ) {
        $this->title = $title;
        $this->author = $author;
        $this->price = $price;
        $this->pubyear = $pubyear;
        $this->id = $id;
    }
}
