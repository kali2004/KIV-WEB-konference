<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class PaperModel
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /**
     * Fetches all published papers along with their author's username.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getPublishedPapers(): array
    {
        $sql = "
            SELECT 
                p.id,
                p.title,
                p.abstract,
                p.pdf_original_name,
                p.decided_at,
                p.created_at,
                u.username AS author_name
            FROM papers p
            LEFT JOIN users u ON p.author_id = u.id
            WHERE p.status = 'published'
            ORDER BY p.decided_at DESC, p.created_at DESC
        ";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll();
    }

    public function createPaper(int $authorId, string $title, string $abstract, string $pdfStoredName, string $pdfOriginalName): int
    {
        $sql = "INSERT INTO papers (author_id, title, abstract, pdf_stored_name, pdf_original_name)
                VALUES (:author_id, :title, :abstract, :pdf_stored_name, :pdf_original_name)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':author_id'         => $authorId,
            ':title'             => $title,
            ':abstract'          => $abstract,
            ':pdf_stored_name'   => $pdfStoredName,
            ':pdf_original_name' => $pdfOriginalName,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function getPapersByAuthor(int $authorId): array
    {
        $sql = "SELECT id, title, abstract, pdf_stored_name, pdf_original_name, status, created_at
                FROM papers
                WHERE author_id = :author_id
                ORDER BY created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':author_id' => $authorId]);

        return $stmt->fetchAll();
    }

    public function getPaperById(int $id): ?array
    {
        $sql = "SELECT id, author_id, title, abstract, pdf_stored_name, pdf_original_name, status, created_at
                FROM papers
                WHERE id = :id
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $paper = $stmt->fetch();

        return $paper ?: null;
    }

    public function updatePaper(int $id, string $title, string $abstract, ?string $pdfStoredName = null, ?string $pdfOriginalName = null): void
    {
        if ($pdfStoredName !== null && $pdfOriginalName !== null) {
            $sql = "UPDATE papers
                    SET title = :title,
                        abstract = :abstract,
                        pdf_stored_name = :pdf_stored_name,
                        pdf_original_name = :pdf_original_name
                    WHERE id = :id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':id'                => $id,
                ':title'             => $title,
                ':abstract'          => $abstract,
                ':pdf_stored_name'   => $pdfStoredName,
                ':pdf_original_name' => $pdfOriginalName,
            ]);
        } else {
            $sql = "UPDATE papers
                    SET title = :title,
                        abstract = :abstract
                    WHERE id = :id";

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':id'       => $id,
                ':title'    => $title,
                ':abstract' => $abstract,
            ]);
        }
    }

    public function deletePaper(int $id): void
    {
        $sql = "DELETE FROM papers WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public function getAllPapersWithAuthors(): array
    {
        $sql = "SELECT p.id, p.author_id, p.title, p.pdf_original_name, p.status, p.created_at, u.username AS author_name
                FROM papers p
                JOIN users u ON p.author_id = u.id
                ORDER BY p.created_at DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    public function updateStatus(int $paperId, string $status): void
    {
        $sql = "UPDATE papers SET status = :status WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':status' => $status, ':id' => $paperId]);
    }
}