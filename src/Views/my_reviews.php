<?php
use App\Core\View;

/**
 * @var array<int, array<string, mixed>> $assignments
 * @var string[] $errors
 */
?>

<h1 class="mb-4">Moje recenze a úkoly</h1>

<?php if (isset($_GET['saved'])): ?>
    <div class="alert alert-success">Hodnocení bylo úspěšně uloženo.</div>
<?php endif; ?>

<?php if (empty($assignments)): ?>
    <div class="alert alert-info">
        Zatím nemáte žádné přiřazené úkoly ani vlastní recenze.
    </div>
<?php else: ?>

    <!-- 
    <?php foreach ($assignments as $item): ?>
        <?php
        $isDone     = ($item['reviewed_at'] !== null);
        $isAssigned = ($item['assigned_by'] !== null);
        $isLocked   = ($item['status'] === 'rejected');
        ?>
        <div class="card mb-4 shadow-sm <?= ($isAssigned && !$isDone) ? 'border-warning' : '' ?>">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <strong><?= View::e($item['title']) ?></strong>
                    <span class="text-muted ms-2 small">
                        (Autor: <?= View::e($item['author_name'] ?? 'Smazaný autor') ?>)
                    </span>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <?php if ($isAssigned): ?>
                        <span class="badge bg-info text-dark">
                            Úkol od: <?= View::e($item['assigned_by_name'] ?? 'Admin') ?>
                        </span>
                    <?php else: ?>
                        <span class="badge bg-light text-dark border">Vlastní recenze</span>
                    <?php endif; ?>

                    <?php if ($isDone): ?>
                        <span class="badge bg-success">Ohodnoceno</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Čeká na splnění</span>
                    <?php endif; ?>

                    <a href="index.php?page=paper_download&id=<?= (int) $item['paper_id'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                        Otevřít PDF
                    </a>
                </div>
            </div>

            <div class="card-body">
                <p class="text-muted small mb-3">
                    <strong>Abstrakt:</strong> <?= nl2br(View::e($item['abstract'])) ?>
                </p>

                <?php if ($isLocked): ?>
                    <div class="alert alert-secondary mb-0">
                        Příspěvek byl zamítnut – recenzi již nelze upravovat.
                    </div>
                <?php else: ?>
                    <form action="index.php?page=review_submit" method="POST">
                        <input type="hidden" name="paper_id" value="<?= (int) $item['paper_id'] ?>">
                        <input type="hidden" name="redirect_to" value="my_reviews">

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Originalita (1–5)</label>
                                <select class="form-select" name="score_originality" required>
                                    <option value="">-- Vyberte --</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?= $i ?>" <?= ((int) ($item['score_originality'] ?? 0) === $i) ? 'selected' : '' ?>><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Odborná kvalita (1–5)</label>
                                <select class="form-select" name="score_quality" required>
                                    <option value="">-- Vyberte --</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?= $i ?>" <?= ((int) ($item['score_quality'] ?? 0) === $i) ? 'selected' : '' ?>><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Relevance (1–5)</label>
                                <select class="form-select" name="score_relevance" required>
                                    <option value="">-- Vyberte --</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?= $i ?>" <?= ((int) ($item['score_relevance'] ?? 0) === $i) ? 'selected' : '' ?>><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Slovní komentář</label>
                            <textarea class="form-control" name="comment" rows="3" required><?= View::e($item['comment'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm">
                            <?= $isDone ? 'Změnit hodnocení' : 'Odeslat recenzi' ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>