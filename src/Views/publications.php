 <?php use App\Core\View; ?>

<h1 class="mb-4 text-center"><?= View::e($title ?? 'Konferenční příspěvky') ?></h1>

<?php if (empty($papers)): ?>
    <div class="alert alert-info">
        Zatím nebyly odevzdány žádné příspěvky.
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($papers as $paper): ?>
            <?php
            $status = $paper['status'] ?? 'in_review';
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
            <div class="col-md-6">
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
                            Autor: <?= View::e($paper['author_name'] ?? 'Smazaný autor') ?>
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