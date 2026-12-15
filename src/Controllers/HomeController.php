<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\PaperModel;
use App\Models\ReviewModel;

class HomeController
{
    public function index(): void
    {
        $paperModel  = new PaperModel();
        $reviewModel = new ReviewModel();

        $papers = $paperModel->getAllPapers();

        foreach ($papers as &$paper) {
            $allReviews = $reviewModel->getReviewsByPaper((int) $paper['id']);
            // Vyfiltrujeme jen skutečně dokončené recenze (reviewed_at není NULL)
            $paper['reviews'] = array_filter(
                $allReviews,
                fn(array $r): bool => $r['reviewed_at'] !== null
            );
        }
        unset($paper);

        View::render('publications', [
            'title'  => 'Publikované příspěvky',
            'papers' => $papers,
        ]);
    }

    public function home(): void
    {
        $paperModel  = new PaperModel();
        $reviewModel = new ReviewModel();

        $papers = $paperModel->getAllPapers();

        foreach ($papers as &$paper) {
            $allReviews = $reviewModel->getReviewsByPaper((int) $paper['id']);
            // Vyfiltrujeme jen skutečně dokončené recenze (reviewed_at není NULL)
            $paper['reviews'] = array_filter(
                $allReviews,
                fn(array $r): bool => $r['reviewed_at'] !== null
            );
        }
        unset($paper);

        View::render('home', [
        ]);
    }
}