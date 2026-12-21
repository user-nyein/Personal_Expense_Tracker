<?php
    session_start();
    $pageTitle = 'Login | Tally';
    include __DIR__.'/../layouts/header.php';

    $loginError = $_SESSION['login_error']??'';
    $successMessage = $_SESSION['success_message']?? '';
    unset ($_SESSION['login_error'], $_SESSION['success_message']);

    $lockedUntil = $_SESSION['login_locked_until']?? 0;
    $isLocked = $lockedUntil>time();
    if($isLocked){
        unset($_SESSION['login_locked_until']);
    }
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
                <div class="auth-message auth-success-message" role="status">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>
                        <?= htmlspecialchars($successMessage, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </div>
            <?php endif; ?>

            <?php if($loginError !== ''): ?>
                <div class="auth-message auth-error-message" role="status">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>
                        <?= htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </div>
            <?php endif; ?>
            
            <?php if($isLocked): ?>
                <div class="auth-lockout" role="alert">
                    <div class="auth-lockout-icon">
                        <i class="bi bi-lock-fill"></i>
                    </div>

                    <h3>Account Temporarily Locked</h3>

                    <p>
                        Too many unsuccessful login attempts have been detected.
                        For security reasons, your account is temporarily locked.
                    </p>

                    <div class="auth-lockout-time">
                        <i class="bi bi-clock"></i>
                        <span>Please try again after the 15-minute lockout period.</span>
                    </div>
                </div>
                <?php else: ?>

                <form method="POST" action="../../controllers/AuthController.php">
                    <input type="hidden" name="action" value="login">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-input" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="upass">Password</label>
                        <div class="password-field">
                            <input type="password" class="form-input" id="upass" name="upass" required>
                            <button type="button" class="password-toggle" data-target="upass" aria-label="Show password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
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
            <?php endif; ?>
        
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