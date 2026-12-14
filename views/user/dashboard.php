<?php
$currentPage = 'dashboard';
include __DIR__ . '/../layouts/header.php';

?>
<div class="dashboard-layout">

    <?php include __DIR__.'/../layouts/sidebar.php'; ?>

    <main class="dashboard-content">
        <?php include __DIR__.'/../layouts/topbar.php'; ?>
        <div class="page-heading">

            <h1>Dashboard</h1>

            <p>
                A clear view of your financial activity.
            </p>

        </div>

        <div class="summary-grid">

            <div class="metric-card income-card">
                <div class="metric-icon income">
                    <i class="bi bi-arrow-up-right"></i>
                </div>
                <span>Total Income</span>
                <h3>1.9M MMK</h3>
                <small>+12% this month</small>
            </div>

            <div class="metric-card expense-card">
                <span>Total Expenses</span>
                <h3>880K MMK</h3>
                <small>-5% this month</small>
            </div>

            <div class="metric-card balance-card">
                <span>Current Balance</span>
                <h3>1.1M MMK</h3>
                <small>Healthy cash flow</small>
            </div>

            <div class="metric-card goal-card">
                <span>Saving Goals</span>
                <h3>60%</h3>
                <small>Average completion</small>
            </div>

        </div>

        <div class="dashboard-grid">

            <div class="dashboard-card chart-card">
                <h3>Income vs Expenses</h3>
                <canvas id="incomeExpenseChart"></canvas>
            </div>

            <div class="dashboard-card category-card">

                <h3>Spending By Category</h3>

                <p class="card-subtitle">
                    This month's breakdown
                </p>

                <div class="category-layout">

                    <div class="category-chart">
                        <canvas id="categoryChart"></canvas>
                    </div>

                    <div class="category-legend">

                        <div class="category-item">
                            <span class="dot housing"></span>
                            <span>Housing</span>
                            <strong>350K MMK</strong>
                        </div>

                        <div class="category-item">
                            <span class="dot food"></span>
                            <span>Food & Dining</span>
                            <strong>187K MMK</strong>
                        </div>

                        <div class="category-item">
                            <span class="dot insurance"></span>
                            <span>Insurance</span>
                            <strong>80K MMK</strong>
                        </div>

                        <div class="category-item">
                            <span class="dot entertainment"></span>
                            <span>Entertainment</span>
                            <strong>57K MMK</strong>
                        </div>

                        <div class="category-item">
                            <span class="dot utilities"></span>
                            <span>Utilities</span>
                            <strong>65K MMK</strong>
                        </div>

                        <div class="category-item">
                            <span class="dot other"></span>
                            <span>Other</span>
                            <strong>86K MMK</strong>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="dashboard-grid">

            <div class="dashboard-card">
                <h3>Active Budgets</h3>
            </div>

            <div class="dashboard-card">
                <h3>Recent Transactions</h3>
            </div>

        </div>

        <div class="dashboard-grid">

            <div class="dashboard-card">
                <h3>Saving Goals</h3>
            </div>

            <div class="dashboard-card">
                <h3>Financial Insights</h3>
            </div>

        </div>

    </main>

</div>

<?php include __DIR__.'/../layouts/footer.php'; ?>