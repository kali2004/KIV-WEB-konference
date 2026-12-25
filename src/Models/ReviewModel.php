<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class ReviewModel
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /**
     * Přiřadí recenzenta ke článku a uloží, který administrátor ho přiřadil.
     */
    public function assignReviewer(int $paperId, int $reviewerId, int $assignedBy): void
    {
        $sql = "INSERT IGNORE INTO reviews (paper_id, reviewer_id, assigned_by)
                VALUES (:paper_id, :reviewer_id, :assigned_by)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':paper_id'    => $paperId,
            ':reviewer_id' => $reviewerId,
            ':assigned_by' => $assignedBy,
        ]);
    }

    /**
     * Vrátí všechny recenze přiřazené k danému článku včetně jména recenzenta.
     */
    public function getReviewsByPaper(int $paperId): array
    {
        $sql = "SELECT r.id, r.paper_id, r.reviewer_id,
                       r.score_originality, r.score_quality, r.score_relevance,
                       r.comment, r.assigned_at, r.reviewed_at,
                       u.username AS reviewer_name
                FROM reviews r
                LEFT JOIN users u ON r.reviewer_id = u.id
                WHERE r.paper_id = :paper_id
                ORDER BY r.assigned_at ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':paper_id' => $paperId]);

        return $stmt->fetchAll();
    }

    /**
     * Spočítá hotové (již odevzdané) recenze pro daný článek.
     */
    public function countCompletedReviews(int $paperId): int
    {
        $sql = "SELECT COUNT(*)
                FROM reviews
                WHERE paper_id = :paper_id AND reviewed_at IS NOT NULL";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':paper_id' => $paperId]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Načte všechny články přiřazené konkrétnímu recenzentovi (pro ReviewController).
     */
    public function getAssignedPapersForReviewer(int $reviewerId): array
    {
        $sql = "SELECT r.id AS review_id, r.paper_id, r.assigned_by,
                    r.score_originality, r.score_quality, r.score_relevance,
                    r.comment, r.assigned_at, r.reviewed_at,
                    p.title, p.abstract, p.pdf_original_name, p.status,
                    u.username AS author_name,
                    admin_u.username AS assigned_by_name
                FROM reviews r
                JOIN papers p ON r.paper_id = p.id
                LEFT JOIN users u ON p.author_id = u.id
                LEFT JOIN users admin_u ON r.assigned_by = admin_u.id
                WHERE r.reviewer_id = :reviewer_id
                ORDER BY
                    (r.assigned_by IS NOT NULL AND r.reviewed_at IS NULL) DESC,
                    (r.assigned_by IS NOT NULL) DESC,
                    r.assigned_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':reviewer_id' => $reviewerId]);

        return $stmt->fetchAll();
    }

    /**
     * Uloží nebo aktualizuje hodnocení recenzenta a nastaví čas odevzdání.
     */
    public function submitReview(int $reviewId, int $reviewerId, int $originality, int $quality, int $relevance, string $comment): void
    {
        $sql = "UPDATE reviews
                SET score_originality = :originality,
                    score_quality     = :quality,
                    score_relevance   = :relevance,
                    comment           = :comment,
                    reviewed_at       = NOW()
                WHERE id = :id AND reviewer_id = :reviewer_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id'          => $reviewId,
            ':reviewer_id' => $reviewerId,
            ':originality' => $originality,
            ':quality'     => $quality,
            ':relevance'   => $relevance,
            ':comment'     => $comment,
        ]);
    }

    public function isReviewerAssigned(int $paperId, int $reviewerId): bool
    {
        $sql = "SELECT 1 FROM reviews WHERE paper_id = :paper_id AND reviewer_id = :reviewer_id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':paper_id' => $paperId, ':reviewer_id' => $reviewerId]);

        return (bool) $stmt->fetchColumn();
    }

    public function getReviewAssignmentById(int $reviewId, int $reviewerId): ?array
    {
        $sql = "SELECT r.id, r.paper_id, r.reviewer_id, p.status
                FROM reviews r
                JOIN papers p ON r.paper_id = p.id
                WHERE r.id = :id AND r.reviewer_id = :reviewer_id
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id'          => $reviewId,
            ':reviewer_id' => $reviewerId,
        ]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function upsertOpenReview(int $paperId,int $reviewerId,int $originality,int $quality,int $relevance,string $comment): void 
    {
        $sql = "INSERT INTO reviews (
                    paper_id,
                    reviewer_id,
                    score_originality,
                    score_quality,
                    score_relevance,
                    comment,
                    reviewed_at
                )
                VALUES (
                    :paper_id,
                    :reviewer_id,
                    :originality,
                    :quality,
                    :relevance,
                    :comment,
                    NOW()   
                )
                ON DUPLICATE KEY UPDATE
                    score_originality = VALUES(score_originality),
                    score_quality     = VALUES(score_quality),
                    score_relevance   = VALUES(score_relevance),
                    comment           = VALUES(comment),
                    reviewed_at       = NOW()";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':paper_id'    => $paperId,
            ':reviewer_id' => $reviewerId,
            ':originality' => $originality,
            ':quality'     => $quality,
            ':relevance'   => $relevance,
            ':comment'     => $comment,
        ]);
    }

    
}