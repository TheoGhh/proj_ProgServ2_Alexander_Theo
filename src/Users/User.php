<?php

namespace Users;

class User implements UserInterface {
    const USERNAME_MIN_LENGTH = 3;
    const USERNAME_MAX_LENGTH = 30;
    const EMAIL_MAX_LENGTH = 120;
    const PASSWORD_MIN_LENGTH = 8;

    private ?int $id;
    private string $username;
    private string $email;
    private string $passwordHash = '';
    private ?string $photo = null;
    private ?string $creationDate = null;
    private bool $isAdmin = false;

    public function __construct(?int $id, string $username, string $email, ?string $password = null) {
        $this->id = $id;
        $this->setUsername($username);
        $this->setEmail($email);

        if ($password !== null) {
            $this->setPassword($password);
        }
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getUsername(): string {
        return $this->username;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getPasswordHash(): string {
        return $this->passwordHash;
    }

    public function getPhoto(): ?string {
        return $this->photo;
    }

    public function getCreationDate(): ?string {
        return $this->creationDate;
    }

    public function isAdmin(): bool {
        return $this->isAdmin;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setUsername(string $username): void {
        $username = trim($username);
        $length = mb_strlen($username);

        if ($length < self::USERNAME_MIN_LENGTH || $length > self::USERNAME_MAX_LENGTH) {
            throw new \InvalidArgumentException(
                'errors.username_length'
            );
        }

        $this->username = $username;
    }

    public function setEmail(string $email): void {
        $email = trim($email);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > self::EMAIL_MAX_LENGTH) {
            throw new \InvalidArgumentException('errors.email_invalid');
        }

        $this->email = $email;
    }

    public function setPassword(string $password): void {
        if (mb_strlen($password) < self::PASSWORD_MIN_LENGTH) {
            throw new \InvalidArgumentException(
                'errors.password_length'
            );
        }

        $this->passwordHash = password_hash($password, PASSWORD_DEFAULT);
    }

    public function setPasswordHash(string $passwordHash): void {
        $this->passwordHash = $passwordHash;
    }

    public function setPhoto(?string $photo): void {
        $this->photo = $photo;
    }

    public function setCreationDate(?string $creationDate): void {
        $this->creationDate = $creationDate;
    }

    public function setIsAdmin(bool $isAdmin): void {
        $this->isAdmin = $isAdmin;
    }

    public function verifyPassword(string $password): bool {
        return password_verify($password, $this->passwordHash);
    }
}
