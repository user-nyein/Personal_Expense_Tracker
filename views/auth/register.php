<?php
$pageTitle = 'Register | Tally';
include __DIR__ . '/../layouts/header.php';
include __DIR__.'/../../config/db_connection.php';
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

            <div class="register-progress">
                <div class="register-progress-step active" id="stepIndicator1">
                    <span>1</span>
                    Account Details
                </div>
                <div class="register-progress-line"></div>
                <div class="register-progress-step" id="stepIndicator2">
                    <span>2</span>
                    Account Setup
                </div>
            </div>
            <form class="auth-form" id="registerForm" action="../../controllers/AuthController.php" method="POST">
                <input type="hidden" name="action" value="register">

                <div id="registerStep1">

                    <div class="form-row">

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-input" required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-input" required>
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label for="upass">Password</label>
                            <div class="password-field">
                                <input type="password" class="form-input" id="upass" name="upass" required>
                                <button type="button" class="password-toggle" data-target="upass" aria-label="Show password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <small>Use 8 or more characters.</small>
                        </div>

                        <div class="form-group">
                            <label for="con_upass">Confirm Password</label>
                            <div class="password-field">
                                <input type="password" class="form-input" id="con_upass" name="con_upass" required>
                                <button type="button" class="password-toggle" data-target="con_upass" aria-label="Show password">
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>
                        </div>

                    </div>

                    <p class="register-error" id="registerError" hidden></p>
                    <button type="button" class="btn-primary-custom auth-btn" id="continueRegister">
                        Continue<i class="bi bi-arrow-right"></i>
                    </button>
                </div>


                <div id="registerStep2" hidden>
                    <span class="auth-label">ACCOUNT SETUP</span>
                    <h3 class="register-step-title">Almost there!</h3>
                    <p class="register-step-description">Complete your account details.</p>
                
                    <div class="form-group">
                        <label for="user_type">User Type</label>
                        <select class="form-input" name="user_type" id="user_type" required>
                            <option value="" selected disabled>Select your user type</option>
                            <?php 
                                $utypeQ = "select * from usertypes order by typeName";
                                $utypeStmt=$conn->prepare($utypeQ);
                                $utypeStmt->execute();
                                $utype=$utypeStmt->get_result();
                                while($row=$utype->fetch_assoc()){
                                    $id = $row['typeID'];
                                    $name = $row['typeName'];
                                    echo "<option value='$id'>$name</option>";
                                }
                                
                            ?>
                            
                        </select>
                    </div>
                    

                    <div class="form-group">
                        <label for="security_question">Security Question</label>

                        <select class="form-input" name="security_question" required>
                            <option value="" selected disabled>
                                Choose a question only you can answer
                            </option>

                            <?php 
                                $quesQ="select * from securityquestions order by questionID";
                                $quesStmt=$conn->prepare($quesQ);
                                $quesStmt->execute();
                                $ques=$quesStmt->get_result();
                                while($row=$ques->fetch_assoc())
                                    {
                                        $id=$row['questionID'];
                                        $q=$row['question'];
                                        echo "<option value='$id'>$q</option>";
                                    }
                            
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Secret Answer</label>
                        <input type="text" class="form-input" name="secret_answer" required>
                    </div>

                    <div class="register-actions">
                        <button type="button" class="btn-secondary-custom" id="backRegister">
                            <i class="bi bi-arrow-left"></i>Back
                        </button>

                        <button type="submit" class="btn-primary-custom">
                            Create Account
                        </button>
                    </div>
                </div>
                <p class="auth-footer">
                    Already have an account?
                    <a href="login.php">Log In</a>
                </p>

            </form>

        </div>

    </div>

</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>