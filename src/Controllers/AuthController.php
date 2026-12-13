<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\UserModel;

class AuthController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function register(): void
    {
        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username        = trim((string) ($_POST['username'] ?? ''));
            $email           = trim((string) ($_POST['email'] ?? ''));
            $password        = (string) ($_POST['password'] ?? '');
            $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

            $old = ['username' => $username, 'email' => $email];

            // 1. Validace vstupů
            if ($username === '' || mb_strlen($username) < 3) {
                $errors[] = 'Uživatelské jméno musí mít alespoň 3 znaky.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Zadejte platnou e-mailovou adresu.';
            }
            if (mb_strlen($password) < 6) {
                $errors[] = 'Heslo musí mít alespoň 6 znaků.';
            }
            if ($password !== $passwordConfirm) {
                $errors[] = 'Zadaná hesla se neshodují.';
            }

            // 2. Kontrola duplicit v DB (jen pokud prošla základní validace)
            if (empty($errors)) {
                if ($this->userModel->findByUsername($username) !== null) {
                    $errors[] = 'Toto uživatelské jméno je již obsazené.';
                }
                if ($this->userModel->findByEmail($email) !== null) {
                    $errors[] = 'Tento e-mail je již zaregistrovaný.';
                }
            }
            
            // 3. Uložení uživatele a přesměrování (PRG)
            if (empty($errors)) {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $this->userModel->create($username, $email, $hash);

                header('Location: index.php?page=login&registered=1');
                exit;
            }
        }
        
        View::render('register', [
            'title'  => 'Registrace',
            'errors' => $errors,
            'old'    => $old,
        ]);
    }

    public function login(): void
    {
        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim((string) ($_POST['email'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $old      = ['email' => $email];

            $user = $this->userModel->findByEmail($email);

            // Ověření existence účtu a hesla najednou (stejná hláška proti enumeraci)
            if ($user === null || !password_verify($password, $user['password_hash'])) {
                $errors[] = 'Neplatný e-mail nebo heslo.';
            } elseif ((int) $user['is_blocked'] === 1) {
                $errors[] = 'Váš účet byl zablokován administrátorem.';
            }

            if (empty($errors)) {
                // Ochrana proti Session Fixation
                session_regenerate_id(true);

                $_SESSION['user_id']  = (int) $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = $user['role'];

                header('Location: index.php?page=home');
                exit;
            }
        }

        View::render('login', [
            'title'  => 'Přihlášení',
            'errors' => $errors,
            'old'    => $old,
        ]);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();

        header('Location: index.php?page=home');
        exit;
    }
}