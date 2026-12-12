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
}