<?php use App\Core\View; ?>

<h1 class="mb-4">Moje recenze</h1>

<?php if (isset($_GET['saved'])): ?>
    <div class="alert alert-success">Hodnocení bylo úspěšně uloženo.</div>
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

<?php if (empty($assignments)): ?>
    <div class="alert alert-info">
        Zatím vám nebyly přiřazeny žádné příspěvky k recenzi.
    </div>
<?php else: ?>
    <?php foreach ($assignments as $item): ?>
        <?php
        $isDone   = ($item['reviewed_at'] !== null);
        $isLocked = ($item['status'] === 'published');
        ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <strong><?= View::e($item['title']) ?></strong>
                    <span class="text-muted ms-2">
                        (Autor: <?= View::e($item['author_name'] ?? 'Smazaný autor') ?>)
                    </span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="index.php?page=paper_download&id=<?= (int) $item['paper_id'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                        Otevřít PDF
                    </a>
                    <?php if ($isDone): ?>
                        <span class="badge bg-success">Ohodnoceno</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Čeká na recenzi</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card-body">
                <p class="text-muted small mb-3">
                    <strong>Abstrakt:</strong> <?= nl2br(View::e($item['abstract'])) ?>
                </p>

                <?php if ($isLocked): ?>
                    <div class="alert alert-secondary mb-0">
                        Příspěvek již byl publikován – recenzi nelze dále upravovat.
                        <div class="mt-2 small">
                            <strong>Vaše známky:</strong>
                            Originalita: <?= (int) $item['score_originality'] ?>/5,
                            Kvalita: <?= (int) $item['score_quality'] ?>/5,
                            Relevance: <?= (int) $item['score_relevance'] ?>/5<br>
                            <strong>Komentář:</strong> <?= View::e($item['comment'] ?? '') ?>
                        </div>
                    </div>
                <?php else: ?>
                    <form action="index.php?page=review_submit" method="POST">
                        <input type="hidden" name="review_id" value="<?= (int) $item['review_id'] ?>">

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label" for="orig_<?= (int) $item['review_id'] ?>">Originalita (1–5)</label>
                                <select class="form-select" id="orig_<?= (int) $item['review_id'] ?>" name="score_originality" required>
                                    <option value="">-- Vyberte --</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?= $i ?>" <?= ((int) ($item['score_originality'] ?? 0) === $i) ? 'selected' : '' ?>>
                                            <?= $i ?> <?= $i === 5 ? '(Výborná)' : ($i === 1 ? '(Nedostatečná)' : '') ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="qual_<?= (int) $item['review_id'] ?>">Odborná kvalita (1–5)</label>
                                <select class="form-select" id="qual_<?= (int) $item['review_id'] ?>" name="score_quality" required>
                                    <option value="">-- Vyberte --</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?= $i ?>" <?= ((int) ($item['score_quality'] ?? 0) === $i) ? 'selected' : '' ?>>
                                            <?= $i ?> <?= $i === 5 ? '(Výborná)' : ($i === 1 ? '(Nedostatečná)' : '') ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label" for="rel_<?= (int) $item['review_id'] ?>">Relevance ke konferenci (1–5)</label>
                                <select class="form-select" id="rel_<?= (int) $item['review_id'] ?>" name="score_relevance" required>
                                    <option value="">-- Vyberte --</option>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?= $i ?>" <?= ((int) ($item['score_relevance'] ?? 0) === $i) ? 'selected' : '' ?>>
                                            <?= $i ?> <?= $i === 5 ? '(Výborná)' : ($i === 1 ? '(Nedostatečná)' : '') ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="comm_<?= (int) $item['review_id'] ?>">Slovní komentář pro autora a administrátora</label>
                            <textarea
                                class="form-control"
                                id="comm_<?= (int) $item['review_id'] ?>"
                                name="comment"
                                rows="3"
                                required
                            ><?= View::e($item['comment'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm">
                            <?= $isDone ? 'Aktualizovat hodnocení' : 'Odeslat recenzi' ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>