<?php 
    include "views/layouts/header.php";
?>

<body>
<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top border-bottom">
    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            <span class="logo-icon"><i class="bi bi-graph-up-arrow"></i></span>
            Tally
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#features">Features</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#dashboard">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#how-it-works">How It Works</a>
                </li>
            </ul>

            <div class="d-flex gap-2">
                <a href="views/auth/login.php" class="btn-secondary-custom">Login</a>

                <a href="views/auth/register.php" class="btn-primary-custom">
                    Get Started
                </a>
            </div>

        </div>

    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6">

                <span class="hero-badge">
                    Personal Finance Made Simple
                </span>

                <h1>
                    Take Control of Your
                    <span>Personal Finances</span>
                </h1>

                <p class="hero-text">
                    Track expenses, manage budgets, monitor saving goals,
                    and gain valuable financial insights all in one place.
                </p>

                <div class="hero-buttons">
                    <a href="views/auth/register.php" class="btn-primary-custom">
                        Create Account
                    </a>

                    <a href="#features" class="btn-ghost-custom">
                        Explore Features
                    </a>
                </div>

            </div>

            <div class="col-lg-6">

                <div class="dashboard-preview">

                    <div class="card-mini balance">
                        <small>Total Balance</small>
                        <h3>1,250,000 MMK</h3>
                    </div>

                    <div class="row mt-3">

                        <div class="col-6">
                            <div class="stat-card income">
                                <span>Income</span>
                                <h4>+500K</h4>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="stat-card expense">
                                <span>Expense</span>
                                <h4>-200K</h4>
                            </div>
                        </div>

                    </div>

                    <div class="chart-bars mt-4">

                        <div class="bar h1"></div>
                        <div class="bar h2"></div>
                        <div class="bar h3"></div>
                        <div class="bar h4"></div>
                        <div class="bar h5"></div>
                        <div class="bar h6"></div>

                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<!-- STATS -->
<section class="stats-section">

    <div class="container">

        <div class="row text-center">

            <div class="col-md-3">
                <h2>7+</h2>
                <p>Core Features</p>
            </div>

            <div class="col-md-3">
                <h2>100%</h2>
                <p>Private Data Access</p>
            </div>

            <div class="col-md-3">
                <h2>24/7</h2>
                <p>Accessibility</p>
            </div>

            <div class="col-md-3">
                <h2>Responsive</h2>
                <p>All Devices</p>
            </div>

        </div>

    </div>

</section>

<!-- FEATURES -->
<section id="features" class="section">

    <div class="container">

        <div class="section-title">
            <span>OUR FEATURES</span>
            <h2>Everything You Need to Manage Your Money</h2>
            <p>
                Powerful tools designed to help you track expenses, control budgets,
                and achieve your financial goals.
            </p>
        </div>

        <div class="row g-3">

            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon blue">
                        <i class="bi bi-cash-stack"></i>
                    </div>

                    <div class="feature-content">
                        <h5>Transactions</h5>

                        <p>
                            Record income and expenses with detailed tracking.
                        </p>                    
                    </div>

                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon green">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <div class="feature-content">
                        <h5>Recurring Expenses</h5>

                        <p>
                            Automatically manage subscriptions and monthly bills.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon orange">
                        <i class="bi bi-pie-chart"></i>
                    </div>

                    <div class="feature-content">
                        <h5>Budget Tracking</h5>

                        <p>
                            Monitor spending limits and budget usage.
                        </p>                        
                    </div>

                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon pink">
                        <i class="bi bi-bullseye"></i>
                    </div>

                    <div class="feature-content">
                        <h5>Saving Goals</h5>

                        <p>
                            Set targets and track your progress easily.
                        </p>                        
                    </div>


                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon purple">
                        <i class="bi bi-receipt"></i>
                    </div>

                    <div class="feature-content">
                        <h5>Receipt Storage</h5>

                        <p>
                            Keep digital copies of receipts securely.
                        </p>                        
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon yellow">
                        <i class="bi bi-bell"></i>
                    </div>

                    <div class="feature-content">
                        <h5>Notifications</h5>

                        <p>
                            Stay informed about budgets and reminders.
                        </p>                        
                    </div>


                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon red">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>

                    <div class="feature-content">
                        <h5>Insights</h5>

                        <p>
                            Discover spending patterns and trends.
                        </p>                        
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="feature-card">
                    <div class="feature-icon sky">
                        <i class="bi bi-shield-check"></i>
                    </div>

                    <div class="feature-content">
                        <h5>Secure Access</h5>

                        <p>
                            Protect financial data with secure authentication.
                        </p>                        
                    </div>
                </div>
            </div>

        </div>

    </div>

</section>

<!-- HOW IT WORKS -->
<section id="how-it-works" class="section bg-light">

    <div class="container">

        <div class="section-title">
            <span>HOW IT WORKS</span>
            <h2>Start Managing Your Money in Minutes</h2>
            <p>Follow four simple steps to take control of your finances.</p>
        </div>

        <div class="process-wrapper">

            <div class="process-line"></div>

            <div class="process-step">
                <div class="process-icon">
                    <i class="bi bi-person-plus"></i>
                </div>

                <h5>Create Account</h5>
                <p>Register and set up your personal profile.</p>
            </div>

            <div class="process-step">
                <div class="process-icon">
                    <i class="bi bi-wallet2"></i>
                </div>

                <h5>Add Transactions</h5>
                <p>Record income and expenses daily.</p>
            </div>

            <div class="process-step">
                <div class="process-icon">
                    <i class="bi bi-pie-chart"></i>
                </div>

                <h5>Set Budgets</h5>
                <p>Control spending with category budgets.</p>
            </div>

            <div class="process-step">
                <div class="process-icon">
                    <i class="bi bi-graph-up-arrow"></i>
                </div>

                <h5>Track Progress</h5>
                <p>Monitor savings and financial insights.</p>
            </div>

        </div>

    </div>

</section>

<!-- CTA -->
<section class="cta">

    <div class="container">

        <div class="cta-box">

            <div>
                <h2>Start Managing Your Money Today</h2>

                <p>
                    Build better financial habits and achieve your goals.
                </p>
            </div>

            <a href="views/auth/register.php" class="btn-cta">
                Create Your Account
            </a>

        </div>

    </div>

</section>

<footer>

    <div class="container">

        <p>@ 2026 Tally Personal Expense Tracker</p>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>