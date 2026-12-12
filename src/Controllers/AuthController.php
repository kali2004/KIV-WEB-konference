<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\PaperModel;

class AuthController
{
    public function loginForm(): void
    {
        $paperModel = new PaperModel();
        $papers = $paperModel->getPublishedPapers();

        View::render('login', [
            'title'  => 'Publikované příspěvky',
            'papers' => $papers,
        ]);
    }

    public function registerForm(): void
    {
        $paperModel = new PaperModel();
        $papers = $paperModel->getPublishedPapers();

        View::render('register', [
            'title'  => 'Publikované příspěvky',
            'papers' => $papers,
        ]);
    }
}