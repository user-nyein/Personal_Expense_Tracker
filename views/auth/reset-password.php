<?php

$pageTitle = "Reset Password | Tally";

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
                RESET PASSWORD
            </span>

            <h2>Create a new password.</h2>

            <p class="auth-subtitle">
                Your new password should be secure and easy for you to remember.
            </p>

            <form class="auth-form" action="login.php" method="post">

                <div class="step-indicator">

                    <div class="step completed">
                        <span><i class="bi bi-check"></i></span>
                        Account
                    </div>

                    <div class="step-line active"></div>

                    <div class="step completed">
                        <span><i class="bi bi-check"></i></span>
                        Verify
                    </div>

                    <div class="step-line active"></div>

                    <div class="step active">
                        <span>3</span>
                        Reset
                    </div>

                </div>

                <div class="form-group">
                    <label>New Password</label>

                    <input
                        type="password"
                        class="form-input">
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>

                    <input
                        type="password"
                        class="form-input">
                </div>
                    <button type="submit" class="btn-primary-custom auth-btn">
                        Reset Password
                    </button>                    


            </form>

        </div>

    </div>

</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>