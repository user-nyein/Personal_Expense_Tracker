<?php

    session_start();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        header('Location: ../user/dashboard.php');
        exit();
    }

    $pageTitle = 'Login | Tally';
    include __DIR__.'/../layouts/header.php';

    $successMessage = $_SESSION['success_message']?? '';
    unset($_SESSION['success_message']);

?>

<section class="auth-page">

    <div class="auth-left">

        <div class="auth-brand">
            <span class="logo-icon">
                <i class="bi bi-graph-up-arrow"></i>
            </span>

            <span>Tally</span>
        </div>

        <div class="auth-content">

            <span class="auth-badge">
                MONEY WITH INTENTION
            </span>

            <h1>
                A calmer way to stay on top of your money.
            </h1>

            <p>
                Record everyday finances, plan ahead, and understand your progress in one focused workspace.
            </p>

        </div>

    </div>

    <div class="auth-right">

        <div class="auth-container">

            <a href="../../index.php" class="auth-back">
                <i class="bi bi-arrow-left"></i>
                Back to Tally
            </a>

            <span class="auth-label">
                WELCOME BACK
            </span>

            <h2>Log in to Tally.</h2>

            <p class="auth-subtitle">
                Continue to your personal workspace and see your finances in one clear view.
            </p>

            <?php if($successMessage !== ''): ?>
                <div class="auth-success-message" role="status">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>
                        <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </div>
            <?php endif; ?>
            <form method="POST">

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-input" name="email">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="form-input" name="password">
                </div>

                <div class="form-links">
                    <a href="forgot-password.php">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit" class="btn-primary-custom auth-btn">
                    Log In
                </button>

            </form>

            <div class="auth-note">
                <i class="bi bi-info-circle"></i>
                Repeated failed login attempts may temporarily lock your account.
            </div>

            <p class="auth-footer">
                New to Tally?
                <a href="register.php">
                    Create an account
                </a>
            </p>

        </div>

    </div>

</section>

<?php include '../layouts/footer.php'; ?>