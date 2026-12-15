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

        $currentUserRole = $_SESSION['role'] ?? '';
        $targetUserId    = (int) ($_POST['user_id'] ?? 0);
        $newRole         = trim((string) ($_POST['role'] ?? ''));

        if ($targetUserId <= 0 || $targetUserId === (int) $_SESSION['user_id']) {
            header('Location: index.php?page=admin_users');
            exit;
        }

        // 1. Ochrana: Běžný admin nesmí upravovat existujícího admina ani superadmina
        $targetUser = $this->userModel->findById($targetUserId);
        if ($targetUser === null) {
            http_response_code(404);
            exit;
        }

        if ($currentUserRole === 'admin' && in_array($targetUser['role'], ['admin', 'superadmin'], true)) {
            http_response_code(403);
            echo 'Oprávnění odepřeno: Pouze superadmin může upravovat účty administrátorů.';
            exit;
        }

        // 2. Whitelist rolí podle toho, kdo formulář odesílá
        $allowedRoles = ($currentUserRole === 'superadmin')
            ? ['author', 'reviewer', 'admin']
            : ['author', 'reviewer'];

        if (!in_array($newRole, $allowedRoles, true)) {
            http_response_code(403);
            echo 'Nemáte oprávnění přiřadit tuto roli.';
            exit;
        }

        $this->userModel->updateRole($targetUserId, $newRole);
        header('Location: index.php?page=admin_panel');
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
            header('Location: index.php?page=admin_panel');
            exit;
        }

        // 2. Normalizace hodnoty na striktní 0 nebo 1
        $normalizedBlocked = ($isBlocked === 1) ? 1 : 0;

        $this->userModel->setBlocked($targetUserId, $normalizedBlocked);

        header('Location: index.php?page=admin_panel');
        exit;
    }

    public function papers(): void
    {
        $this->requireAdmin();

        $paperModel  = new \App\Models\PaperModel();
        $reviewModel = new \App\Models\ReviewModel();

        $papers    = $paperModel->getAllPapersWithAuthors();
        $reviewers = $this->userModel->getActiveReviewers();

        // Attach assigned reviews and completed count to each paper
        foreach ($papers as &$paper) {
            $paperId = (int) $paper['id'];
            $paper['reviews']         = $reviewModel->getReviewsByPaper($paperId);
            $paper['completed_count'] = $reviewModel->countCompletedReviews($paperId);
        }
        unset($paper);

        View::render('papers', [
            'title'     => 'Manage Papers & Reviews',
            'papers'    => $papers,
            'reviewers' => $reviewers,
        ]);
    }

    public function assignReviewer(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        $paperId    = (int) ($_POST['paper_id'] ?? 0);
        $reviewerId = (int) ($_POST['reviewer_id'] ?? 0);

        $paperModel = new \App\Models\PaperModel();
        $paper      = $paperModel->getPaperById($paperId);
        $reviewer   = $this->userModel->findById($reviewerId);

        // Validate existence, reviewer role, and prevent author self-review
        if (
            $paper !== null
            && $reviewer !== null
            && $reviewer['role'] === 'reviewer'
            && (int) $reviewer['is_blocked'] === 0
            && (int) $paper['author_id'] !== $reviewerId
        ) {
            $reviewModel = new \App\Models\ReviewModel();
            $reviewModel->assignReviewer($paperId, $reviewerId, $_SESSION['user_id']);
        }

        header('Location: index.php?page=admin_papers');
        exit;
    }

    public function decidePaper(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }

        $paperId   = (int) ($_POST['paper_id'] ?? 0);
        $newStatus = trim((string) ($_POST['status'] ?? ''));

        if (!in_array($newStatus, ['published', 'rejected'], true)) {
            http_response_code(400);
            exit;
        }

        $reviewModel = new \App\Models\ReviewModel();
        if ($reviewModel->countCompletedReviews($paperId) < 1) {
            http_response_code(400);
            echo 'At least 3 completed reviews are required before making a final decision.';
            exit;
        }

        $paperModel = new \App\Models\PaperModel();
        $paperModel->updateStatus($paperId, $newStatus);

        header('Location: index.php?page=admin_papers');
        exit;
    }
}