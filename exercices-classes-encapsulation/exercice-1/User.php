<?php

class User {
    public function __construct(
        private int $id,
        private string $username,
        private string $password
    ) {}

    public function getId(): int { return $this->id; }
    public function setId(int $id): void { $this->id = $id; }

    public function getUsername(): string { return $this->username; }
    public function setUsername(string $username): void { $this->username = $username; }

    public function getPassword(): string { return $this->password; }
    public function setPassword(string $password): void { $this->password = $password; }
}

/*
Pour tester**, ouvre `http://localhost/php-3wa/bre05-poo-j9/exercice-1/index.php.` dans ton navigateur. Tu dois voir s'afficher :
```
Jane Doe
Sarah Connor
*/