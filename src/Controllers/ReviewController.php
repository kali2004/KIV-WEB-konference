<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\ReviewModel;

class ReviewController
{
    private ReviewModel $reviewModel;

    public function __construct()
    {
        $this->reviewModel = new ReviewModel();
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
        $reviewId    = (int) ($_POST['review_id'] ?? 0);
        $originality = (int) ($_POST['score_originality'] ?? 0);
        $quality     = (int) ($_POST['score_quality'] ?? 0);
        $relevance   = (int) ($_POST['score_relevance'] ?? 0);
        $comment     = trim((string) ($_POST['comment'] ?? ''));

        $errors = [];

        // 1. Ověření existence přiřazení a stavu článku (ochrana proti IDOR a úpravě publikovaného článku)
        $assignment = $this->reviewModel->getReviewAssignmentById($reviewId, $reviewerId);
        if ($assignment === null) {
            http_response_code(403);
            echo 'Toto hodnocení vám nebylo přiřazeno.';
            exit;
        }

        if ($assignment['status'] === 'published') {
            http_response_code(403);
            echo 'Publikovaný příspěvek již nelze znovu hodnotit.';
            exit;
        }

        // 2. Validace rozsahu známek (1–5) a neprázdného komentáře
        foreach ([$originality, $quality, $relevance] as $score) {
            if ($score < 1 || $score > 5) {
                $errors[] = 'Všechna tři hodnoticí kritéria musí být na škále 1 až 5.';
                break;
            }
        }

        if ($comment === '') {
            $errors[] = 'Vyplňte prosím slovní komentář k příspěvku.';
        }

        // 3. Pokud jsou chyby, vykreslíme stránku znovu s chybovou hláškou
        if (!empty($errors)) {
            $assignments = $this->reviewModel->getAssignedPapersForReviewer($reviewerId);

            View::render('reviews/my_reviews', [
                'title'       => 'Moje recenze',
                'assignments' => $assignments,
                'errors'      => $errors,
            ]);
            return;
        }

        // 4. Uložení hodnocení a PRG přesměrování
        $this->reviewModel->submitReview(
            $reviewId,
            $reviewerId,
            $originality,
            $quality,
            $relevance,
            $comment
        );

        header('Location: index.php?page=my_reviews&saved=1');
        exit;
    }
}