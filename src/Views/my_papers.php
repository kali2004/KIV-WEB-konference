<?php use App\Core\View; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Moje příspěvky</h1>
    <a href="index.php?page=paper_create" class="btn btn-primary">+ Nový příspěvek</a>
</div>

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
                        'submitted'    => 'bg-secondary',
                        'in_review'  => 'bg-warning text-dark',
                        'published'    => 'bg-success',
                        'rejected'    => 'bg-danger',
                        default        => 'bg-secondary',
                    };
                    ?>
                    <tr>
                        <td class="fw-semibold"><?= View::e($paper['title']) ?></td>
                        <td>
                            <span class="badge <?= $badgeClass ?>">
                                <?= View::e($paper['status']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="index.php?page=paper_download&id=<?= (int) $paper['id'] ?>" class="small">
                                <?= View::e($paper['pdf_original_name']) ?>
                            </a>
                        </td>
                        <td class="text-muted small"><?= View::e($paper['created_at']) ?></td>
                        <td class="text-end">
                            <?php if (!$isPublished): ?>
                                <a href="index.php?page=paper_edit&id=<?= (int) $paper['id'] ?>" class="btn btn-sm btn-outline-primary">
                                    Upravit
                                </a>
                                <form action="index.php?page=paper_delete" method="POST" class="d-inline" onsubmit="return confirm('Opravdu chcete tento příspěvek smazat?');">
                                    <input type="hidden" name="id" value="<?= (int) $paper['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Smazat</button>
                                </form>
                                <a href="index.php?page=paper_download&id=<?= (int) $paper['id'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                    Otevřít PDF

                                </a>
                            <?php else: ?>
                                <span class="text-muted small">Uzamčeno (publikováno)</span>
                            <?php endif; ?>
                        </td>                 
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>