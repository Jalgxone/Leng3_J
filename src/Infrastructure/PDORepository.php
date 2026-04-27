<?php

namespace App\Infrastructure;

use App\Domain\User;
use App\Domain\UserRepository;
use PDO;

class PDORepository implements UserRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByUsername(string $username): ?User
    {
        // Buscamos al usuario por su nombre usando sentencias preparadas
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return new User($data['id'], $data['username'], $data['password'], $data['email']);
    }

    public function findByEmail(string $email): ?User
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $data = $stmt->fetch();

        if (!$data) return null;

        return new User($data['id'], $data['username'], $data['password'], $data['email']);
    }

    public function save(User $user): bool
    {
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        return $stmt->execute([
            $user->getUsername(),
            $user->getEmail(),
            $user->getPasswordHash()
        ]);
    }
}
