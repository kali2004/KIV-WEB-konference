<?php

namespace App\Controllers;

use App\Core\View;
use App\Models\PaperModel;

use finfo;

/**
 * @var array<string, mixed> $paper
 * @var array<int, array<string, mixed>> $reviews
 * @var array<string, mixed>|null $myReview
 * @var string[] $errors
 */

class PaperController
{   
    private PaperModel $paperModel;
    private string $uploadDir;

    public function __construct()
    { 
        $this->paperModel = new PaperModel();
        // Složka leží mimo public/, tj. o úroveň výš než src/
        $this->uploadDir = __DIR__ . '/../../storage/uploads/';
    }

    public function myPapers(): void
    {

        $authorId    = (int) $_SESSION['user_id'];
        $papers      = $this->paperModel->getPapersByAuthor($authorId);
        $reviewModel = new \App\Models\ReviewModel();

        foreach ($papers as &$paper) {
            $allReviews = $reviewModel->getReviewsByPaper((int) $paper['id']);
            $paper['reviews'] = array_filter(
                $allReviews,
                fn(array $r): bool => $r['reviewed_at'] !== null
            );
        }
        unset($paper);

        View::render('my_papers', [
            'title'  => 'Moje příspěvky',
            'papers' => $papers,
        ]);
    }

    private function handlePdfUpload(array $file, array &$errors): ?array
    {
        // 1. Kontrola chyb přenosu PHP
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $errors[] = 'Nahrání PDF souboru selhalo. Zkuste to prosím znovu.';
            return null;
        }

        // 2. Kontrola maximální velikosti (např. 10 MB)
        $maxBytes = 10 * 1024 * 1024;
        if ($file['size'] > $maxBytes) {
            $errors[] = 'PDF soubor nesmí být větší než 10 MB.';
            return null;
        }

        // 3. Ověření skutečného MIME typu podle obsahu souboru
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if ($mimeType !== 'application/pdf') {
            $errors[] = 'Nahraný soubor musí být platný dokument PDF.';
            return null;
        }

        // 4. Vytvoření cílové složky, pokud ještě neexistuje
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }

        // 5. Generování bezpečného náhodného názvu souboru na disk
        $storedName = bin2hex(random_bytes(16)) . '.pdf';
        $destination = $this->uploadDir . $storedName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $errors[] = 'Nepodařilo se uložit soubor na server.';
            return null;
        }

        // Původní název očistíme od cest (basename) jen pro zobrazení v UI a DB
        $originalName = basename((string) $file['name']);

        return [
            'stored'   => $storedName,
            'original' => $originalName,
        ];
    }

    public function create(): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title    = trim((string) ($_POST['title'] ?? ''));
            $abstract = trim((string) ($_POST['abstract'] ?? ''));
            $old      = ['title' => $title, 'abstract' => $abstract];

            if ($title === '') {
                $errors[] = 'Vyplňte název příspěvku.';
            }
            if ($abstract === '') {
                $errors[] = 'Vyplňte abstrakt příspěvku.';
            }

            $uploaded = null;
            if (empty($errors)) {
                $uploaded = $this->handlePdfUpload($_FILES['pdf_file'] ?? [], $errors);
            }

            if (empty($errors) && $uploaded !== null) {
                $this->paperModel->createPaper(
                    (int) $_SESSION['user_id'],
                    $title,
                    $abstract,
                    $uploaded['stored'],
                    $uploaded['original']
                );

                header('Location: index.php?page=my_papers');
                var_dump($errors, $uploaded);
                exit;
            }
        }

        View::render('paper_form', [
            'title'  => 'Nový příspěvek',
            'errors' => $errors,
            'old'    => $old,
        ]);
    }

    public function download(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $paper = $this->paperModel->getPaperById($id);
        $reviewModel = new \App\Models\ReviewModel();

        if ($paper === null) {
            http_response_code(404);
            echo 'Příspěvek nenalezen.';
            exit;
        }

        // Kontrola oprávnění: jestli je user reviewer u papíru
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $role   = $_SESSION['role'] ?? '';
        $isOwner = ($userId > 0 && (int) $paper['author_id'] === $userId);
        $isAdmin = in_array($role, ['admin', 'superadmin'], true);
        $isAssignedReviewer = ($userId > 0 && $reviewModel->isReviewerAssigned($id, $userId));

        if ($paper['status'] !== 'published' && !$isOwner && !$isAdmin && !$isAssignedReviewer) {

            http_response_code(403);
            echo 'Nemáte oprávnění stáhnout tento soubor.';
            exit;
        }

        $filePath = $this->uploadDir . basename($paper['pdf_stored_name']);

        if (!is_file($filePath)) {
            http_response_code(404);
            echo 'Soubor na disku chybí.';
            exit;
        }

        // Odeslání PDF prohlížeči
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . str_replace('"', '', $paper['pdf_original_name']) . '"');
        header('Content-Length: ' . filesize($filePath));

        readfile($filePath);
        exit;
    }

    private function findEditablePaperOrAbort(int $paperId): array
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=login');
            exit;
        }

        $paper = $this->paperModel->getPaperById($paperId);

        if ($paper === null) {
            http_response_code(404);
            echo 'Příspěvek nebyl nalezen.';
            exit;
        }

        if ((int) $paper['author_id'] !== (int) $_SESSION['user_id']) {
            http_response_code(403);
            echo 'Nemáte oprávnění upravovat cizí příspěvek.';
            exit;
        }

        if ($paper['status'] === 'published') {
            http_response_code(403);
            echo 'Publikovaný příspěvek již nelze upravit ani smazat.';
            exit;
        }

        return $paper;
    }

    private function deletePdfFile(string $storedName): void
    {
        $filePath = $this->uploadDir . basename($storedName);
        if ($storedName !== '' && is_file($filePath)) {
            unlink($filePath);
        }
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $paper = $this->findEditablePaperOrAbort($id);

        $errors = [];
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title    = trim((string) ($_POST['title'] ?? ''));
            $abstract = trim((string) ($_POST['abstract'] ?? ''));
            $old      = ['title' => $title, 'abstract' => $abstract];

            if ($title === '') {
                $errors[] = 'Vyplňte název příspěvku.';
            }
            if ($abstract === '') {
                $errors[] = 'Vyplňte abstrakt příspěvku.';
            }

            // Zjistíme, zda uživatel vůbec vybral nový soubor
            $hasNewFile = isset($_FILES['pdf_file'])
                && ($_FILES['pdf_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

            $uploaded = null;
            if (empty($errors) && $hasNewFile) {
                $uploaded = $this->handlePdfUpload($_FILES['pdf_file'], $errors);
            }

            if (empty($errors)) {
                if ($uploaded !== null) {
                    $this->paperModel->updatePaper(
                        $id,
                        $title,
                        $abstract,
                        $uploaded['stored'],
                        $uploaded['original']
                    );
                    // Nový soubor i DB jsou bezpečně uložené -> smažeme staré PDF
                    $this->deletePdfFile($paper['pdf_stored_name']);
                } else {
                    // Autor upravil jen texty, PDF zůstává původní
                    $this->paperModel->updatePaper($id, $title, $abstract);
                }

                header('Location: index.php?page=my_papers');
                exit;
            }
        }

        View::render('paper_form', [
            'title'  => 'Upravit příspěvek',
            'paper'  => $paper,
            'errors' => $errors,
            'old'    => $old,
        ]);
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo 'Metoda není povolena.';
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $paper = $this->findEditablePaperOrAbort($id);

        // 1. Smažeme záznam z databáze (kaskádově se smažou i případné rozpracované recenze)
        $this->paperModel->deletePaper($id);

        // 2. Odstraníme PDF soubor ze složky storage/uploads/
        $this->deletePdfFile($paper['pdf_stored_name']);

        header('Location: index.php?page=my_papers');
        exit;
    }

    public function detail(): void
    {
        $id    = (int) ($_GET['id'] ?? 0);
        $paper = $this->paperModel->getPaperById($id);

        if ($paper === null) {
            http_response_code(404);
            echo 'Příspěvek nenalezen.';
            exit;
        }

        $reviewModel = new \App\Models\ReviewModel();
        $allReviews  = $reviewModel->getReviewsByPaper($id);

        // Zobrazíme jen dokončené recenze (reviewed_at IS NOT NULL)
        $completedReviews = array_filter(
            $allReviews,
            fn(array $r): bool => $r['reviewed_at'] !== null
        );

        // Najdeme recenzi přihlášeného recenzenta (pokud už článek hodnotil), aby se předvyplnil formulář
        $currentUserId = (int) ($_SESSION['user_id'] ?? 0);
        $myReview      = null;

        if ($currentUserId > 0) {
            foreach ($allReviews as $review) {
                if ((int) ($review['reviewer_id'] ?? 0) === $currentUserId) {
                    $myReview = $review;
                    break;
                }
            }
        }

        View::render('paper_detail', [
            'title'    => $paper['title'],
            'paper'    => $paper,
            'reviews'  => $completedReviews,
            'myReview' => $myReview,
            'errors'   => [],
        ]);
    }
}