<?php
$pageTitle = 'Register | Tally';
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

            <a href="../../index.php" class="auth-back">
                <i class="bi bi-arrow-left"></i>
                Back to Tally
            </a>

            <span class="auth-label">
                CREATE AN ACCOUNT
            </span>

            <h2>Start your Tally.</h2>

            <p class="auth-subtitle">
                Set up your personal account to begin organizing income, expenses, budgets and goals.
            </p>

            <form class="auth-form" method="POST">

                <div class="form-row">

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" class="form-input">
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" class="form-input">
                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-input" name="password">
                        <small>Use 8 or more characters.</small>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" class="form-input" name="confirm_password">
                    </div>

                </div>

                <div class="form-group">
                    <label>User Type</label>

                    <select class="form-input" name="user_type">
                        <option selected disabled>Select your user type</option>
                        <option>Student</option>
                        <option>Employee</option>
                        <option>Business Owner</option>
                        <option>Freelancer</option>
                        <option>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Security Question</label>

                    <select class="form-input" name="security_question">
                        <option selected disabled>
                            Choose a question only you can answer
                        </option>

                        <option>
                            What was the name of your first school?
                        </option>

                        <option>
                            What is your childhood nickname?
                        </option>

                        <option>
                            What was your dream job as a child?
                        </option>

                        <option>
                            What is the name of your favourite teacher?
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Secret Answer</label>
                    <input type="text" class="form-input" name="secret_answer">
                </div>

                <button type="submit" class="btn-primary-custom auth-btn">
                    Create Account
                </button>

                <p class="auth-footer">
                    Already have an account?
                    <a href="login.php">Log In</a>
                </p>

            </form>

        </div>

    </div>

</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>