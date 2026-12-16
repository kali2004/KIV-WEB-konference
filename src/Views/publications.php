<?php
use App\Core\View;

/**
 * @var array<int, array<string, mixed>> $papers
 */

// Sesbíráme unikátní seznam autorů pro výběrové menu
$authors = [];
foreach ($papers as $p) {
    $name = $p['author_name'] ?? 'Smazaný autor';
    $authors[$name] = $name;
}
sort($authors);
?>

<h1 class="mb-4 text-center"><?= View::e($title ?? 'Konferenční příspěvky') ?></h1>

<?php if (empty($papers)): ?>
    <div class="alert alert-info">
        Zatím nebyly odevzdány žádné příspěvky.
    </div>
<?php else: ?>
    <!-- Filtrační lišta -->
    <div class="card shadow-sm mb-4 bg-light">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="filterSearch" class="form-label small fw-semibold">Hledat v názvu nebo abstraktu</label>
                    <input type="text" id="filterSearch" class="form-control" placeholder="Zadejte klíčové slovo...">
                </div>
                <div class="col-md-3">
                    <label for="filterAuthor" class="form-label small fw-semibold">Autor</label>
                    <select id="filterAuthor" class="form-select">
                        <option value="all">Všichni autoři</option>
                        <?php foreach ($authors as $author): ?>
                            <option value="<?= View::e($author) ?>"><?= View::e($author) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="filterStatus" class="form-label small fw-semibold">Stav řízení</label>
                    <select id="filterStatus" class="form-select">
                        <option value="all">Všechny stavy</option>
                        <option value="published">Publikováno</option>
                        <option value="in_review">V recenzním řízení</option>
                        <option value="rejected">Zamítnuto</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="button" id="filterReset" class="btn btn-outline-secondary">Resetovat</button>
                </div>
            </div>
            <div class="small text-muted mt-2">
                Zobrazeno příspěvků: <strong id="visibleCount"><?= count($papers) ?></strong> z <?= count($papers) ?>
            </div>
        </div>
    </div>

    <div id="noResultsMessage" class="alert alert-warning d-none">
        Zvolenému filtru neodpovídá žádný příspěvek.
    </div>

    <div class="row g-4" id="papersGrid">
        <?php foreach ($papers as $paper): ?>
            <?php
            $status = $paper['status'] ?? 'in_review';
            $authorName = $paper['author_name'] ?? 'Smazaný autor';
            $badgeClass = match ($status) {
                'published' => 'bg-success',
                'in_review' => 'bg-warning text-dark',
                'rejected'  => 'bg-danger',
                default     => 'bg-secondary',
            };
            $statusLabel = match ($status) {
                'published' => 'Publikováno',
                'in_review' => 'V recenzním řízení',
                'rejected'  => 'Zamítnuto',
                default     => $status,
            };

            $reviews = $paper['reviews'] ?? [];
            $reviewCount = count($reviews);
            $avgScore = null;

            if ($reviewCount > 0) {
                $sum = 0;
                foreach ($reviews as $rev) {
                    $sum += ((int) $rev['score_originality'] + (int) $rev['score_quality'] + (int) $rev['score_relevance']) / 3;
                }
                $avgScore = round($sum / $reviewCount, 1);
            }
            ?>
            <div class="col-md-6 paper-card-item"
                 data-status="<?= View::e($status) ?>"
                 data-author="<?= View::e($authorName) ?>"
                 data-search="<?= View::e(mb_strtolower($paper['title'] . ' ' . $paper['abstract'])) ?>">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <h5 class="card-title mb-0">
                                <a href="index.php?page=paper_detail&id=<?= (int) $paper['id'] ?>" class="text-decoration-none text-dark">
                                    <?= View::e($paper['title']) ?>
                                </a>
                            </h5>
                            <span class="badge <?= $badgeClass ?>"><?= View::e($statusLabel) ?></span>
                        </div>

                        <h6 class="card-subtitle mb-3 text-muted small">
                            Autor: <?= View::e($authorName) ?>
                        </h6>

                        <p class="card-text flex-grow-1">
                            <?= nl2br(View::e(mb_strimwidth((string) $paper['abstract'], 0, 220, '...'))) ?>
                        </p>

                        <div class="border-top pt-3 mt-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="small text-muted">
                                <?php if ($reviewCount > 0): ?>
                                    Recenze: <strong><?= $reviewCount ?></strong> · Průměr: <strong><?= $avgScore ?> / 5</strong>
                                <?php else: ?>
                                    Zatím bez recenzí
                                <?php endif; ?>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="index.php?page=paper_detail&id=<?= (int) $paper['id'] ?>" class="btn btn-sm btn-primary">
                                    Detail a recenze
                                </a>
                                <a href="index.php?page=paper_download&id=<?= (int) $paper['id'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                                    PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>