<?php
/**
 * Класс User - представляет пользователя (администратора)
 */
class User {
    public int $id;
    public string $login;
    public string $password;
    public string $email;
    public string $created;
    
    /**
     * Конструктор класса User
     */
    public function __construct(
        string $login = '',
        string $password = '',
        string $email = '',
        int $id = 0,
        string $created = ''
    ) {
        $this->login = $login;
        $this->password = $password;
        $this->email = $email;
        $this->id = $id;
        $this->created = $created;
    }
}
