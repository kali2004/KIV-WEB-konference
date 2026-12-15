<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\ReviewModel;
use App\Models\PaperModel;

class ReviewController
{
    private ReviewModel $reviewModel;
    private PaperModel $paperModel;

    public function __construct()
    {
        $this->reviewModel = new ReviewModel();
        $this->paperModel = new PaperModel();
    }

    /**
     * Ověří, že je uživatel přihlášený a má roli 'reviewer'.
     */
    private function requireReviewer(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        if (($_SESSION['role'] ?? '') !== 'reviewer') {
            http_response_code(403);
            echo 'Přístup odepřen: Tato sekce je pouze pro recenzenty.';
            exit;
        }
    }

    /**
     * Zobrazí seznam článků přiřazených přihlášenému recenzentovi.
     */
    public function myReviews(): void
    {
        $this->requireReviewer();

        $reviewerId  = (int) $_SESSION['user_id'];
        $assignments = $this->reviewModel->getAssignedPapersForReviewer($reviewerId);

        View::render('my_reviews', [
            'title'       => 'Moje recenze',
            'assignments' => $assignments,
            'errors'      => [],
        ]);
    }

    /**
     * Zpracuje odeslání nebo aktualizaci recenze (pouze přes POST).
     */
    public function submit(): void
    {
        $this->requireReviewer();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Metoda není povolena.';
            exit;
        }

        $reviewerId  = (int) $_SESSION['user_id'];
        $paperId     = (int) ($_POST['paper_id'] ?? 0);
        $originality = (int) ($_POST['score_originality'] ?? 0);
        $quality     = (int) ($_POST['score_quality'] ?? 0);
        $relevance   = (int) ($_POST['score_relevance'] ?? 0);
        $comment     = trim((string) ($_POST['comment'] ?? ''));

        // 1. Ověření existence článku
        $paper = $this->paperModel->getPaperById($paperId);
        if ($paper === null) {
            http_response_code(404);
            echo 'Příspěvek nebyl nalezen.';
            exit;
        }

        // 2. Recenzent nesmí hodnotit vlastní článek ani zamítnutý článek (publikovaný hodnotit MŮŽE)
        if ((int) ($paper['author_id'] ?? 0) === $reviewerId) {
            http_response_code(403);
            echo 'Nemůžete hodnotit vlastní příspěvek.';
            exit;
        }

        if ($paper['status'] === 'rejected') {
            http_response_code(403);
            echo 'Zamítnutý příspěvek již nelze hodnotit.';
            exit;
        }

        // 3. Validace rozsahu známek (1–5) a komentáře
        $errors = [];
        foreach ([$originality, $quality, $relevance] as $score) {
            if ($score < 1 || $score > 5) {
                $errors[] = 'Všechna tři hodnoticí kritéria musí být na škále 1 až 5.';
                break;
            }
        }

        if ($comment === '') {
            $errors[] = 'Vyplňte prosím slovní komentář k příspěvku.';
        }

        // 4. Pokud jsou chyby, znovu vykreslíme detail článku i s chybovou hláškou
        if (!empty($errors)) {
            $allReviews       = $this->reviewModel->getReviewsByPaper($paperId);
            $completedReviews = array_filter($allReviews, fn(array $r): bool => $r['reviewed_at'] !== null);

            $myReview = null;
            foreach ($allReviews as $r) {
                if ((int) ($r['reviewer_id'] ?? 0) === $reviewerId) {
                    $myReview = $r;
                    break;
                }
            }

            View::render('papers_detail', [
                'title'    => $paper['title'],
                'paper'    => $paper,
                'reviews'  => $completedReviews,
                'myReview' => $myReview,
                'errors'   => $errors,
            ]);
            return;
        }

        // 5. Uložení nové recenze nebo aktualizace stávající přes ON DUPLICATE KEY UPDATE
        $this->reviewModel->upsertOpenReview(
            $paperId,
            $reviewerId,
            $originality,
            $quality,
            $relevance,
            $comment
        );

        // Přesměrování zpět na detail článku (nebo zpět do my_reviews, pokud odeslal z přehledu)
        $redirect = ($_POST['redirect_to'] ?? '') === 'my_reviews'
            ? 'index.php?page=my_reviews&saved=1'
            : 'index.php?page=paper_detail&id=' . $paperId . '&saved=1';

        header('Location: ' . $redirect);
        exit;
    }
}