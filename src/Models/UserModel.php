<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class UserModel
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    public function findByUsername(string $username): ?array
    {
        $sql = "SELECT id, username, email, password_hash, role, is_blocked
                FROM users
                WHERE username = :username
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT id, username, email, password_hash, role, is_blocked
                FROM users
                WHERE email = :email
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function create(string $username, string $email, string $passwordHash): int
    {
        $sql = "INSERT INTO users (username, email, password_hash)
                VALUES (:username, :email, :password_hash)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':username'      => $username,
            ':email'         => $email,
            ':password_hash' => $passwordHash,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT id, username, email, password_hash, role, is_blocked
                FROM users
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function getAllUsers(string $search = ''): array
    {
        if ($search !== '') {
            $sql = "SELECT id, username, email, role, is_blocked, created_at
                    FROM users
                    WHERE username LIKE :search_user OR email LIKE :search_email
                    ORDER BY id ASC";

            $stmt = $this->pdo->prepare($sql);
            $pattern = '%' . $search . '%';
            $stmt->execute([
                ':search_user'  => $pattern,
                ':search_email' => $pattern, 
            ]);

            return $stmt->fetchAll();
        }

        $sql = "SELECT id, username, email, role, is_blocked, created_at
                FROM users
                ORDER BY id ASC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function updateRole(int $userId, string $role): void
    {
        $sql = "UPDATE users SET role = :role WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':role' => $role, ':id' => $userId]);
    }

    public function setBlocked(int $userId, int $isBlocked): void
    {
        $sql = "UPDATE users SET is_blocked = :is_blocked WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':is_blocked' => $isBlocked, ':id' => $userId]);
    }

    public function getActiveReviewers(): array
    {
        $sql = "SELECT id, username, email
                FROM users
                WHERE role = 'reviewer' AND is_blocked = 0
                ORDER BY username ASC";

        return $this->pdo->query($sql)->fetchAll();
    }
}