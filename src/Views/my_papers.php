<?php
use App\Core\View;

/**
 * @var array<int, array<string, mixed>> $papers
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Moje příspěvky</h1>
    <a href="index.php?page=paper_create" class="btn btn-primary">+ Nový příspěvek</a>
</div>

<!-- tabulka na výpis všech papírů uživatele -->
<?php if (empty($papers)): ?>
    <div class="alert alert-info">
        Zatím jste neodevzdal žádný příspěvek. Klikněte na <strong>Nový příspěvek</strong>.
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Název</th>
                    <th>Stav</th>
                    <th>Hodnocení</th>
                    <th>PDF soubor</th>
                    <th>Vytvořeno</th>
                    <th class="text-end">Akce</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($papers as $paper): ?>
                    <?php
                    $isPublished = ($paper['status'] === 'published');
                    $badgeClass = match ($paper['status']) {
                        'in_review' => 'bg-warning text-dark',
                        'published' => 'bg-success',
                        'rejected'  => 'bg-danger',
                        default     => 'bg-secondary',
                    };
                    $statusLabel = match ($paper['status']) {
                        'in_review' => 'V recenzním řízení',
                        'published' => 'Publikováno',
                        'rejected'  => 'Zamítnuto',
                        default     => $paper['status'],
                    };

                    $reviews     = $paper['reviews'] ?? [];
                    $reviewCount = count($reviews);
                    $avgScore    = null;

                    if ($reviewCount > 0) {
                        $sum = 0;
                        foreach ($reviews as $rev) {
                            $sum += ((int) $rev['score_originality'] + (int) $rev['score_quality'] + (int) $rev['score_relevance']) / 3;
                        }
                        $avgScore = round($sum / $reviewCount, 1);
                    }
                    ?>
                    <tr>
                        <td class="fw-semibold">
                            <a href="index.php?page=paper_detail&id=<?= (int) $paper['id'] ?>" class="text-decoration-none">
                                <?= View::e($paper['title']) ?>
                            </a>
                        </td>
                        <td>
                            <span class="badge <?= $badgeClass ?>">
                                <?= View::e($statusLabel) ?>
                            </span>
                        </td>
                        <td class="small">
                            <?php if ($reviewCount > 0): ?>
                                <strong><?= $avgScore ?> / 5</strong>
                                <span class="text-muted">(<?= $reviewCount ?> <?= $reviewCount === 1 ? 'recenze' : ($reviewCount < 5 ? 'recenze' : 'recenzí') ?>)</span>
                            <?php else: ?>
                                <span class="text-muted">Zatím bez recenzí</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="index.php?page=paper_download&id=<?= (int) $paper['id'] ?>" target="_blank" class="small">
                                <?= View::e($paper['pdf_original_name']) ?>
                            </a>
                        </td>
                        <td class="text-muted small"><?= View::e($paper['created_at']) ?></td>
                        <td class="text-end">
                            <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                <a href="index.php?page=paper_detail&id=<?= (int) $paper['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                    Recenze (<?= $reviewCount ?>)
                                </a>
                                
                                <!-- zakazujeme úpravu článků už publikovaným článkům -->
                                <?php if (!$isPublished): ?>
                                    <a href="index.php?page=paper_edit&id=<?= (int) $paper['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        Upravit
                                    </a>
                                    <form action="index.php?page=paper_delete" method="POST" class="d-inline" onsubmit="return confirm('Opravdu chcete tento příspěvek smazat?');">
                                        <input type="hidden" name="id" value="<?= (int) $paper['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Smazat</button>
                                    </form>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border align-self-center ms-1">Uzamčeno</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>