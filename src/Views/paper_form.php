<?php

/**
 * @var array<string, mixed> $paper
 */
use App\Core\View;

$isEdit = isset($paper['id']);
$actionUrl = $isEdit
    ? 'index.php?page=paper_edit&id=' . (int) $paper['id']
    : 'index.php?page=paper_create';
?>

<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="card-title mb-4">
                    <?= $isEdit ? 'Upravit příspěvek' : 'Nový konferenční příspěvek' ?>
                </h2>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= View::e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Název příspěvku</label>
                        <input
                            type="text"
                            class="form-control"
                            id="title"
                            name="title"
                            maxlength="255"
                            value="<?= View::e($old['title'] ?? $paper['title'] ?? '') ?>"
                            <?php /* value="<?= $paper['title'] ?? '' ?>" */ ?>
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="abstract" class="form-label">Abstrakt</label>
                        <textarea
                            class="form-control"
                            id="abstract"
                            name="abstract"
                            rows="6"
                            required
                        ><?= View::e($old['abstract'] ?? $paper['abstract'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="pdf_file" class="form-label">
                            PDF soubor článku <?= $isEdit ? '(nepovinné – nahraje se jen při změně)' : '' ?>
                        </label>
                        <input
                            type="file"
                            class="form-control"
                            id="pdf_file"
                            name="pdf_file"
                            accept="application/pdf,.pdf"
                            <?= $isEdit ? '' : 'required' ?>
                        >
                        <?php if ($isEdit && !empty($paper['pdf_original_name'])): ?>
                            <div class="form-text">
                                Aktuální soubor: <strong><?= View::e($paper['pdf_original_name']) ?></strong>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <?= $isEdit ? 'Uložit změny' : 'Odevzdat příspěvek' ?>
                        </button>
                        <a href="index.php?page=my_papers" class="btn btn-outline-secondary">Zrušit</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>