<?php

namespace Users;

interface UserInterface {
    public function getId(): ?int;
    public function getUsername(): string;
    public function getEmail(): string;
    public function getPasswordHash(): string;
    public function getPhoto(): ?string;
    public function getCreationDate(): ?string;
    public function isAdmin(): bool;

    public function setId(int $id): void;
    public function setUsername(string $username): void;
    public function setEmail(string $email): void;
    public function setPassword(string $password): void;
    public function setPasswordHash(string $passwordHash): void;
    public function setPhoto(?string $photo): void;
    public function setCreationDate(?string $creationDate): void;
    public function setIsAdmin(bool $isAdmin): void;
    public function verifyPassword(string $password): bool;
}
