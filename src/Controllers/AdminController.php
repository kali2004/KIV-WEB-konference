<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\UserModel;

class AdminController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Společná autorizační pojistka na začátku každé metody.
     */
    private function requireAdmin(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        if (!in_array($_SESSION['role'] ?? '', ['admin', 'superadmin'], true)) {
            http_response_code(403);
            echo 'Přístup odepřen: Tato sekce je pouze pro administrátory.';
            exit;
        }
    }

    /**
     * Zobrazí přehled uživatelů s volitelným vyhledáváním podle jména nebo e-mailu.
     */
    public function admin_panel(): void
    {
        $this->requireAdmin();

        $search = trim((string) ($_GET['q'] ?? ''));
        $users  = $this->userModel->getAllUsers($search);

        View::render('admin_panel', [
            'title' => 'Správa uživatelů',
            'users' => $users,
        ]);
    }

    /**
     * Změní roli vybraného uživatele (pouze přes POST a s kontrolou whitelistu).
     */
    public function changeRole(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Metoda není povolena.';
            exit;
        }

        $targetUserId = (int) ($_POST['user_id'] ?? 0);
        $newRole      = trim((string) ($_POST['role'] ?? ''));

        // 1. Zákaz odebrání/změny role sobě samému
        if ($targetUserId <= 0 || $targetUserId === (int) $_SESSION['user_id']) {
            header('Location: index.php?page=admin_users');
            exit;
        }

        // 2. Whitelist povolených rolí (ochrana proti podvržení hodnoty v POST)
        $allowedRoles = ['author', 'reviewer', 'admin'];
        if (!in_array($newRole, $allowedRoles, true)) {
            http_response_code(400);
            echo 'Neplatná role uživatele.';
            exit;
        }

        $this->userModel->updateRole($targetUserId, $newRole);

        header('Location: index.php?page=admin_users');
        exit;
    }

    /**
     * Zablokuje nebo odblokuje uživatelský účet (pouze přes POST).
     */
    public function toggleBlock(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Metoda není povolena.';
            exit;
        }

        $targetUserId = (int) ($_POST['user_id'] ?? 0);
        $isBlocked    = (int) ($_POST['is_blocked'] ?? 0);

        // 1. Zákaz zablokování vlastního účtu
        if ($targetUserId <= 0 || $targetUserId === (int) $_SESSION['user_id']) {
            header('Location: index.php?page=admin_users');
            exit;
        }

        // 2. Normalizace hodnoty na striktní 0 nebo 1
        $normalizedBlocked = ($isBlocked === 1) ? 1 : 0;

        $this->userModel->setBlocked($targetUserId, $normalizedBlocked);

        header('Location: index.php?page=admin_users');
        exit;
    }
}