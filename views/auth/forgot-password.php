<?php
$pageTitle = "Forgot Password | Tally";
include __DIR__ . '/../layouts/header.php';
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

            <a href="login.php" class="auth-back">
                <i class="bi bi-arrow-left"></i>
                Back to Login
            </a>

            <span class="auth-label">
                ACCOUNT RECOVERY
            </span>

            <h2>Let's get you back in.</h2>

            <p class="auth-subtitle">
                Enter your registered email address to verify your account.
            </p>

            <form class="auth-form" action="verify-security-question.php" method="POST">

                <div class="step-indicator">

                    <div class="step active">
                        <span>1</span>
                        Account
                    </div>

                    <div class="step-line"></div>

                    <div class="step">
                        <span>2</span>
                        Verify
                    </div>

                    <div class="step-line"></div>

                    <div class="step">
                        <span>3</span>
                        Reset
                    </div>

                </div>

                <div class="form-group">
                    <label>Registered Email</label>

                    <input
                        type="email"
                        class="form-input"
                        placeholder="Enter your email address">
                </div>

                <div class="auth-note">
                    <i class="bi bi-info-circle"></i>
                    We'll use your registered email to retrieve your security question.
                </div>

                <button type="submit" class="btn-primary-custom auth-btn">
                    Continue
                </button>

            </form>

        </div>

    </div>

</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>