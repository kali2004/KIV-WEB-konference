<?php use App\Core\View; ?>


<!-- login formulář -->
<div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="card-title mb-4 text-center">Přihlášení</h2>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= View::e($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="index.php?page=login" method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">E-mailová adresa</label>
                        <input
                            type="email"
                            class="form-control"
                            id="text"
                            name="email"
                            value="<?= View::e($old['email'] ?? '') ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Heslo</label>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Přihlásit se</button>
                </form>

                <p class="text-center mt-3 mb-0 small">
                    Nemáte účet? <a href="index.php?page=register">Zaregistrujte se</a>
                </p>
            </div>
        </div>
    </div>
</div>