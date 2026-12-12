<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\PaperModel;

class HomeController
{
    public function index(): void
    {
        $paperModel = new PaperModel();
        $papers = $paperModel->getPublishedPapers();

        View::render('home', [
            'title'  => 'Publikované příspěvky',
            'papers' => $papers,
        ]);
    }
}