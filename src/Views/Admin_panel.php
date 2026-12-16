<?php
use App\Core\View;

$currentUserId = (int) ($_SESSION['user_id'] ?? 0);
$search = (string) ($_GET['q'] ?? '');
$currentUserRole = $_SESSION['role'] ?? '';
$isSuperAdmin    = (($_SESSION['role'] ?? '') === 'superadmin');

?>


<!-- vyhledávání uživatelů -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <h1 class="mb-0">Správa uživatelů</h1>

    <form action="index.php" method="GET" class="d-flex gap-2">
        <input type="hidden" name="page" value="admin_panel">
        <input
            type="text"
            name="q"
            class="form-control"
            placeholder="Hledat jméno nebo e-mail..."
            value="<?= View::e($search) ?>"
        >
        <button type="submit" class="btn btn-outline-primary">Hledat</button>
        <?php if ($search !== ''): ?>
            <a href="index.php?page=admin_panel" class="btn btn-outline-secondary">Zrušit</a>
        <?php endif; ?>
    </form>
</div>

<!-- tabulka uživatelů k nastavení práv a blokování -->
<?php if (empty($users)): ?>
    <div class="alert alert-info">Nebyli nalezeni žádní uživatelé.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Uživatelské jméno</th>
                    <th>E-mail</th>
                    <th>Role</th>
                    <th>Stav účtu</th>
                    <th class="text-end">Blokace</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <?php
                    $isSelf       = ((int) $user['id'] === $currentUserId);
                    $isBlocked    = ((int) $user['is_blocked'] === 1);
                    $targetRole   = $user['role'] ?? 'author';
                    $isPrivileged = in_array($targetRole, ['admin', 'superadmin'], true);

                    // Superadmin může upravovat všechny kromě sebe; běžný admin jen author/reviewer
                    $canManage = (!$isSelf && ($isSuperAdmin || !$isPrivileged));
                    ?>
                    <tr class="<?= $isBlocked ? 'table-danger' : '' ?>">
                        <td><?= (int) $user['id'] ?></td>
                        <td class="fw-semibold">
                            <?= View::e($user['username']) ?>
                            <?php if ($isSelf): ?>
                                <span class="badge bg-info text-dark ms-1">Vy</span>
                            <?php endif; ?>
                        </td>
                        <td><?= View::e($user['email']) ?></td>
                        <td>
                            <?php if (!$canManage): ?>
                                <?php
                                $roleBadge = match ($targetRole) {
                                    'superadmin' => 'bg-dark',
                                    'admin'      => 'bg-primary',
                                    default      => 'bg-secondary',
                                };
                                ?>
                                <span class="badge <?= $roleBadge ?>"><?= View::e($targetRole) ?></span>
                            <?php else: ?>
                                <form action="index.php?page=admin_user_role" method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                                    <select name="role" class="form-select form-select-sm" style="width: auto;">
                                        <option value="author" <?= $targetRole === 'author' ? 'selected' : '' ?>>Author</option>
                                        <option value="reviewer" <?= $targetRole === 'reviewer' ? 'selected' : '' ?>>Reviewer</option>
                                        <?php if ($isSuperAdmin): ?>
                                            <option value="admin" <?= $targetRole === 'admin' ? 'selected' : '' ?>>Admin</option>
                                        <?php endif; ?>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Uložit</button>
                                </form>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($isBlocked): ?>
                                <span class="badge bg-danger">Zablokovaný</span>
                            <?php else: ?>
                                <span class="badge bg-success">Aktivní</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?php if ($canManage): ?>
                                <form action="index.php?page=admin_user_block" method="POST" class="d-inline">
                                    <input type="hidden" name="user_id" value="<?= (int) $user['id'] ?>">
                                    <input type="hidden" name="is_blocked" value="<?= $isBlocked ? 0 : 1 ?>">
                                    <button type="submit" class="btn btn-sm <?= $isBlocked ? 'btn-outline-success' : 'btn-outline-danger' ?>">
                                        <?= $isBlocked ? 'Odblokovat' : 'Zablokovat' ?>
                                    </button>
                                </form>
                            <?php elseif (!$isSelf): ?>
                                <span class="text-muted small">Chráněný účet</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>