<?php use App\Core\View; ?>

<h1 class="mb-4"><?= View::e($title ?? 'Publikované příspěvky') ?></h1>

<?php if (empty($papers)): ?>
    <div class="alert alert-info">
        Zatím nebyly publikovány žádné příspěvky.
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($papers as $paper): ?>
            <div class="col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?= View::e($paper['title']) ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted">
                            Autor: <?= View::e($paper['author_name'] ?? 'Smazaný autor') ?>
                        </h6>
                        <p class="card-text"><?= nl2br(View::e($paper['abstract'])) ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>