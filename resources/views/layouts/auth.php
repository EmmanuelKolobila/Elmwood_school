<?php
use App\Helpers\Session;
use App\Helpers\View;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= View::e($title ?? 'Portal Sign In | Elmwood International School') ?></title>
    <meta name="csrf-token" content="<?= View::e(Session::getCsrfToken()) ?>">

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Font Awesome 6 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Elmwood Custom Stylesheets -->
    <link rel="stylesheet" href="<?= View::asset('css/style.css') ?>">
    <style>
        body {
            background-color: var(--eis-bg);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem 1rem;
        }
        .auth-container {
            width: 100%;
            max-width: 460px;
        }
        .auth-card {
            background: #ffffff;
            border-radius: var(--eis-radius);
            border: 1px solid var(--eis-border);
            box-shadow: var(--eis-shadow);
            padding: 2.25rem;
        }
        .auth-brand-logo {
            width: 58px;
            height: 58px;
            background: linear-gradient(135deg, var(--eis-primary) 0%, #3e5223 100%);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.6rem;
            margin: 0 auto 1rem;
            box-shadow: 0 6px 16px rgba(93, 121, 54, 0.25);
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <!-- Logo & Title -->
       <div class="d-flex flex-column align-items-center justify-content-center text-center mb-3">
            <a href="<?= View::url('/') ?>" class="text-decoration-none">
                <div  style="background: transparent; idth: 130px; height: 65px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                     <img src="images/logo_polished.png" alt="School Logo" style="idth: 80%; height: 100%; object-fit: contain;">
                </div>
                <h3 class="fw-bold mb-0" style="color: var(--eis-primary); letter-spacing: -0.02em;">ELMWOOD</h3>
                <p class="text-muted small text-uppercase fw-semibold" style="letter-spacing: 2px;">International School</p>
            </a>
        </div>

        <!-- Flash Messages -->
        <?php if (Session::hasFlashes()): ?>
            <?php foreach (Session::getFlashes() as $type => $messages): ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="alert alert-<?= View::e($type) ?> alert-dismissible fade show shadow-sm mb-3" role="alert">
                        <?= $msg ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- Auth Form Card -->
        <div class="auth-card">
            <?= $content ?>
        </div>

        <!-- Back to Website Link -->
        <div class="text-center mt-3">
            <a href="<?= View::url('/') ?>"  class="small text-muted text-decoration-none">
                <i class="fa-solid fa-arrow-left me-1"></i> Return to School Website
            </a>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= View::asset('js/app.js') ?>"></script>
</body>
</html>
