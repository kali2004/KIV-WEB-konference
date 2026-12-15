<?php

/**
 * @var array<string, mixed> $paper
 * @var array<int, array<string, mixed>> $reviews
 * @var array<string, mixed>|null $myReview
 * @var string[] $errors
 */

use App\Core\View;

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

$reviewCount = count($reviews);
$overallAvg  = null;
$avgOrig     = null;
$avgQual     = null;
$avgRel      = null;

if ($reviewCount > 0) {
    $sumOrig = 0;
    $sumQual = 0;
    $sumRel  = 0;

    foreach ($reviews as $rev) {
        $sumOrig += (int) $rev['score_originality'];
        $sumQual += (int) $rev['score_quality'];
        $sumRel  += (int) $rev['score_relevance'];
    }
    $avgOrig    = round($sumOrig / $reviewCount, 1);
    $avgQual    = round($sumQual / $reviewCount, 1);
    $avgRel     = round($sumRel / $reviewCount, 1);
    $overallAvg = round(($sumOrig + $sumQual + $sumRel) / ($reviewCount * 3), 1);
}

$isReviewer = (($_SESSION['role'] ?? '') === 'reviewer');
$canReview  = ($isReviewer && $status !== 'rejected' && (int) ($paper['author_id'] ?? 0) !== (int) ($_SESSION['user_id'] ?? 0));
?>

<div class="mb-3">
    <a href="index.php?page=home" class="btn btn-sm btn-outline-secondary">&larr; Zpět na přehled příspěvků</a>
</div>

<?php if (isset($_GET['saved'])): ?>
    <div class="alert alert-success">Vaše recenze byla úspěšně uložena.</div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= View::e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Hlavní karta s detailem článku -->
<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
            <h1 class="h3 mb-0"><?= View::e($paper['title']) ?></h1>
            <span class="badge <?= $badgeClass ?> fs-6"><?= View::e($statusLabel) ?></span>
        </div>

        <p class="text-muted small mb-4">
            Autor: <strong><?= View::e($paper['author_name'] ?? 'Smazaný autor') ?></strong>
            <?php if (!empty($paper['created_at'])): ?>
                · Vytvořeno: <?= View::e($paper['created_at']) ?>
            <?php endif; ?>
        </p>

        <h5>Abstrakt</h5>
        <p class="mb-4"><?= nl2br(View::e($paper['abstract'])) ?></p>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-3 border-top">
            <a href="index.php?page=paper_download&id=<?= (int) $paper['id'] ?>" target="_blank" class="btn btn-primary">
                Otevřít PDF (<?= View::e($paper['pdf_original_name']) ?>)
            </a>

            <?php if ($overallAvg !== null): ?>
                <div class="d-flex flex-wrap align-items-center gap-2 small">
                    <span class="badge bg-primary fs-6">Celkem: <?= $overallAvg ?> / 5</span>
                    <span class="badge bg-light text-dark border">Originalita: <?= $avgOrig ?> / 5</span>
                    <span class="badge bg-light text-dark border">Kvalita: <?= $avgQual ?> / 5</span>
                    <span class="badge bg-light text-dark border">Relevance: <?= $avgRel ?> / 5</span>
                    <span class="text-muted ms-1">(<?= $reviewCount ?> <?= $reviewCount === 1 ? 'recenze' : ($reviewCount < 5 ? 'recenze' : 'recenzí') ?>)</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Formulář pro recenzenta (pokud má roli reviewer a článek není zamítnutý) -->
<?php if ($canReview): ?>
    <div class="card shadow-sm mb-4 border-primary">
        <div class="card-header bg-primary text-white">
            <?= !empty($myReview['reviewed_at']) ? 'Upravit moji recenzi' : 'Napsat recenzi k tomuto příspěvku' ?>
        </div>
        <div class="card-body">
            <form action="index.php?page=review_submit" method="POST">
                <input type="hidden" name="paper_id" value="<?= (int) $paper['id'] ?>">

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label" for="score_originality">Originalita (1–5)</label>
                        <select class="form-select" id="score_originality" name="score_originality" required>
                            <option value="">-- Vyberte --</option>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?= $i ?>" <?= ((int) ($myReview['score_originality'] ?? 0) === $i) ? 'selected' : '' ?>>
                                    <?= $i ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="score_quality">Odborná kvalita (1–5)</label>
                        <select class="form-select" id="score_quality" name="score_quality" required>
                            <option value="">-- Vyberte --</option>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?= $i ?>" <?= ((int) ($myReview['score_quality'] ?? 0) === $i) ? 'selected' : '' ?>>
                                    <?= $i ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="score_relevance">Relevance (1–5)</label>
                        <select class="form-select" id="score_relevance" name="score_relevance" required>
                            <option value="">-- Vyberte --</option>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?= $i ?>" <?= ((int) ($myReview['score_relevance'] ?? 0) === $i) ? 'selected' : '' ?>>
                                    <?= $i ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="comment">Slovní komentář</label>
                    <textarea class="form-control" id="comment" name="comment" rows="3" required><?= View::e($myReview['comment'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <?= !empty($myReview['reviewed_at']) ? 'Aktualizovat recenzi' : 'Odeslat recenzi' ?>
                </button>
            </form>
        </div>
    </div>
<?php endif; ?>

<!-- Seznam všech dokončených recenzí -->
<h2 class="h4 mb-3">Recenze (<?= $reviewCount ?>)</h2>

<?php if ($reviewCount === 0): ?>
    <div class="alert alert-light border">Tento příspěvek zatím nemá žádné dokončené recenze.</div>
<?php else: ?>
    <div class="d-flex flex-column gap-3">
        <?php foreach ($reviews as $review): ?>
            <?php
            $avg = round((
                (int) $review['score_originality'] +
                (int) $review['score_quality'] +
                (int) $review['score_relevance']
            ) / 3, 1);
            ?>
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div>
                            <strong><?= View::e($review['reviewer_name'] ?? 'Smazaný recenzent') ?></strong>
                            <span class="text-muted small ms-2"><?= View::e($review['reviewed_at']) ?></span>
                        </div>
                        <span class="badge bg-primary">Průměr: <?= $avg ?> / 5</span>
                    </div>

                    <div class="small text-muted mb-2">
                        Originalita: <strong><?= (int) $review['score_originality'] ?>/5</strong> ·
                        Odborná kvalita: <strong><?= (int) $review['score_quality'] ?>/5</strong> ·
                        Relevance: <strong><?= (int) $review['score_relevance'] ?>/5</strong>
                    </div>

                    <p class="mb-0"><?= nl2br(View::e($review['comment'] ?? '')) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>