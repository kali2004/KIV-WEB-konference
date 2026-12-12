<?php
use App\Core\View;

$currentPage = $_GET['page'] ?? 'home';
$isLoggedIn  = isset($_SESSION['user_id']);
?>
<header>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php?page=home">Konference</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'home' ? 'active' : '' ?>" href="index.php?page=home">
                            Publikované příspěvky
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    <?php if ($isLoggedIn): ?>
                        <li class="nav-item">
                            <span class="navbar-text text-light me-3">
                                <?= View::e($_SESSION['username'] ?? '') ?>
                                (<?= View::e($_SESSION['role'] ?? '') ?>)
                            </span>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-outline-light btn-sm mt-1" href="index.php?page=logout">Odhlásit se</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'login' ? 'active' : '' ?>" href="index.php?page=login">
                                Přihlášení
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === 'register' ? 'active' : '' ?>" href="index.php?page=register">
                                Registrace
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>