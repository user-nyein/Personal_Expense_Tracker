<?php
$pageTitle = "Verify Identity | Tally";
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

            <a href="forgot-password.php" class="auth-back">
                <i class="bi bi-arrow-left"></i>
                Back
            </a>

            <span class="auth-label">
                ACCOUNT RECOVERY
            </span>

            <h2>Verify your identity.</h2>

            <p class="auth-subtitle">
                Answer the security question associated with your account.
            </p>

            <form class="auth-form" action="reset-password.php" method="POST">

                <div class="step-indicator">

                    <div class="step completed">
                        <span>
                            <i class="bi bi-check"></i>
                        </span>
                        Account
                    </div>

                    <div class="step-line active"></div>

                    <div class="step active">
                        <span>2</span>
                        Verify
                    </div>

                    <div class="step-line"></div>

                    <div class="step">
                        <span>3</span>
                        Reset
                    </div>

                </div>

                <div class="security-question">

                    <span class="question-label">
                        YOUR SECURITY QUESTION
                    </span>

                    <p>
                        What was the name of your first school?
                    </p>

                </div>

                <div class="form-group">

                    <label>Security Answer</label>

                    <input
                        type="text"
                        class="form-input"
                        name="security_answer"
                        placeholder="Enter your answer">

                </div>

                <div class="auth-note">
                    <i class="bi bi-info-circle"></i>
                    Successful verification will allow you to create a new password.
                </div>

                <button
                    type="submit"
                    class="btn-primary-custom auth-btn">
                    Verify
                </button>

            </form>

        </div>

    </div>

</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>