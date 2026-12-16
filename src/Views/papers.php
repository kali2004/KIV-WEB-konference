
<?php 

/**
 * @var array<int, array<string, mixed>> $reviewers
 */
use App\Core\View; 

?>

<h1 class="mb-4">Manage Papers & Reviews</h1>

<?php if (empty($papers)): ?>
    <div class="alert alert-info">No papers have been submitted yet.</div>
<?php else: ?>
    <?php foreach ($papers as $paper): ?>
        <?php
        $assignedIds = array_column($paper['reviews'], 'reviewer_id');
        $canDecide   = ($paper['completed_count'] >= 1);
        ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <strong><?= View::e($paper['title']) ?></strong>
                    <span class="text-muted ms-2">by <?= View::e($paper['author_name']) ?></span>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="index.php?page=paper_download&id=<?= (int) $paper['id'] ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                        Open PDF
                    </a>
                    <span class="badge bg-primary"><?= View::e($paper['status']) ?></span>
                </div>
            </div>

            <div class="card-body">
                <h6>Assigned Reviewers</h6>

                <?php if (empty($paper['reviews'])): ?>
                    <p class="text-muted small">No reviewers assigned yet.</p>
                <?php else: ?>
                    <ul class="list-group mb-3">
                        <?php foreach ($paper['reviews'] as $review): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong><?= View::e($review['reviewer_name']) ?></strong>
                                    <?php if ($review['comment'] !== null): ?>
                                        <div class="small text-muted"><?= View::e($review['comment']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <?php
                                $avgScore = ((int) $review['score_originality'] + (int) $review['score_quality'] + (int) $review['score_relevance']) / 3;;
                                $avgScore = round($avgScore, 1);
                                if ($review['score_quality'] !== null): ?>   
                
                                    <span class="badge bg-success">Score: <?= $avgScore ?> / 5</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>

                <div class="d-flex flex-wrap justify-content-between gap-3">
                    <!-- přiřaď reviwera k papíru-->
                    <form action="index.php?page=admin_assign_reviewer" method="POST" class="d-flex gap-2">
                        <input type="hidden" name="paper_id" value="<?= (int) $paper['id'] ?>">
                        <select name="reviewer_id" class="form-select form-select-sm" required>
                            <option value="">-- Select reviewer --</option>
                            <?php foreach ($reviewers as $rev): ?>
                                <?php if (!in_array($rev['id'], $assignedIds) && (int) $rev['id'] !== (int) $paper['author_id']): ?>
                                    <option value="<?= (int) $rev['id'] ?>">
                                        <?= View::e($rev['username']) ?> (<?= View::e($rev['email']) ?>)
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-primary">Assign</button>
                    </form>

                    <div class="d-flex gap-2">
                        <form action="index.php?page=admin_decide_paper" method="POST">
                            <input type="hidden" name="paper_id" value="<?= (int) $paper['id'] ?>">
                            <input type="hidden" name="status" value="published">
                            <button type="submit" class="btn btn-sm btn-success" <?= $canDecide ? '' : 'disabled' ?>>
                                Publish
                            </button>
                        </form>
                        <form action="index.php?page=admin_decide_paper" method="POST">
                            <input type="hidden" name="paper_id" value="<?= (int) $paper['id'] ?>">
                            <input type="hidden" name="status" value="rejected">
                            <button type="submit" class="btn btn-sm btn-danger" <?= $canDecide ? '' : 'disabled' ?>>
                                Reject
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>