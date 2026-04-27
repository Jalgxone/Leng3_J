<?php

namespace App\Domain;

interface UserRepository
{
    public function findByUsername(string $username): ?User;
    public function findByEmail(string $email): ?User;
    public function save(User $user): bool;
}
