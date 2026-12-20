<?php
$currentPage = 'saving_goals';
include __DIR__ . '/../layouts/header.php';
?>

<div class="dashboard-layout">

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="dashboard-content">

        <?php include __DIR__ . '/../layouts/topbar.php'; ?>

        <div class="saving-header">

            <div class="page-heading">
                <h1>Saving Goals</h1>
                <p>
                    2,830,000 MMK saved toward 5,800,000 MMK
                </p>
            </div>

            <button class="btn-dashboard-primary" id="openGoalForm">
                <i class="bi bi-plus-lg"></i>
                New Saving Goal
            </button>

        </div>

        <div class="saving-form-panel" id="goalFormPanel">

            <div class="saving-form-header">
                <h3>New Saving Goal</h3>
            </div>

            <form>

                <div class="goal-form-grid">

                    <div class="goal-field">
                        <label>GOAL NAME</label>
                        <input type="text" placeholder="e.g. Emergency Fund">
                    </div>

                    <div class="goal-field">
                        <label>TARGET AMOUNT (MMK)</label>
                        <input type="number" placeholder="e.g. 3000000">
                    </div>

                    <div class="goal-field">
                        <label>TARGET DATE</label>
                        <input type="date">
                    </div>

                </div>

                <div class="goal-form-actions">

                    <button type="button" id="cancelGoal"
                        class="btn-dashboard-secondary">
                        Cancel
                    </button>

                    <button type="submit"
                        class="btn-dashboard-primary">
                        Create Goal
                    </button>

                </div>

            </form>

        </div>

        <div class="goal-grid">

            <div class="goal-card">

                <div class="goal-card-header">

                    <h3>Emergency Fund</h3>

                    <div>
                        <span class="goal-status">
                            <i class="bi bi-arrow-repeat"></i>In Progress
                        </span>

                        <button class="goal-action">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                    </div>

                </div>

                <div class="goal-body">

                    <div class="goal-progress-wrap">

                        <canvas
                            class="goal-chart"
                            data-percentage="55">
                        </canvas>

                        <div class="goal-percent">
                            55%
                        </div>

                    </div>

                    <div class="goal-summary">
                        <div class="goal-metric">

                            <div class="goal-metric-icon saved-icon">
                                <i class="bi bi-piggy-bank"></i>
                            </div>

                            <div>
                                <span>Saved</span>
                                <strong>1,650,000 MMK</strong>
                            </div>

                        </div>

                        <div class="goal-metric">

                            <div class="goal-metric-icon target-icon">
                                <i class="bi bi-bullseye"></i>
                            </div>

                            <div>
                                <span>Target</span>
                                <strong>3,000,000 MMK</strong>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="goal-date">

                    <span>Target: Dec 31, 2026</span>

                    <span class="goal-warning">
                        17d left
                    </span>

                </div>

                <p class="goal-remaining">
                    1,350,000 MMK remaining
                </p>

                <button type="button" class="goal-contribute-btn" data-goal='goal1'>
                    <i class="bi bi-wallet2"></i> Add Contribution
                </button>
                <div class="goal-contribution-panel" id="goal1">

                    <div class="goal-contribution-header">

                        <strong>Add Contribution</strong>

                        <button
                            class="close-contribution"
                            data-close="goal1">

                            <i class="bi bi-x"></i>

                        </button>

                    </div>

                    <div class="goal-name-box">
                        Emergency Fund
                    </div>

                    <div class="goal-contribution-grid">

                        <div class="goal-field">
                            <label>Amount (MMK)</label>
                            <input type="number"
                                placeholder="e.g. 50000">
                        </div>

                        <div class="goal-field">
                            <label>Date</label>
                            <input type="date">
                        </div>

                    </div>

                    <button class="btn-dashboard-primary save-contribution-btn">
                        Save Contribution
                    </button>

                </div>

            </div>

            <div class="goal-card">

                <div class="goal-card-header">

                    <h3>New Laptop</h3>

                    <div>
                        <span class="goal-status">
                            <i class="bi bi-arrow-repeat"></i>In Progress
                        </span>

                        <button class="goal-action">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                    </div>

                </div>

                <div class="goal-body">

                    <div class="goal-progress-wrap">

                        <canvas
                            class="goal-chart"
                            data-percentage="60">
                        </canvas>

                        <div class="goal-percent">
                            60%
                        </div>

                    </div>

                    <div class="goal-summary">

                        <div class="goal-metric">

                            <div class="goal-metric-icon saved-icon">
                                <i class="bi bi-piggy-bank"></i>
                            </div>

                            <div>
                                <span>Saved</span>
                                <strong>30,000,000 MMK</strong>
                            </div>

                        </div>

                        <div class="goal-metric">

                            <div class="goal-metric-icon target-icon">
                                <i class="bi bi-bullseye"></i>
                            </div>

                            <div>
                                <span>Target</span>
                                <strong>50,000,000 MMK</strong>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="goal-date">
                    <span>Target: Nov 30, 2026</span>
                </div>

                <p class="goal-remaining">
                    320,000 MMK remaining
                </p>

                <button type="button" class="goal-contribute-btn" data-goal='goal2'>
                    <i class="bi bi-wallet2"></i> Add Contribution
                </button>
                <div class="goal-contribution-panel" id="goal2">

                    <div class="goal-contribution-header">

                        <strong>Add Contribution</strong>

                        <button
                            class="close-contribution"
                            data-close="goal2">

                            <i class="bi bi-x"></i>

                        </button>

                    </div>

                    <div class="goal-name-box">
                        New Laptop
                    </div>

                    <div class="goal-contribution-grid">

                        <div class="goal-field">
                            <label>Amount (MMK)</label>
                            <input type="number"
                                placeholder="e.g. 50000">
                        </div>

                        <div class="goal-field">
                            <label>Date</label>
                            <input type="date">
                        </div>

                    </div>

                    <button class="btn-dashboard-primary save-contribution-btn">
                        Save Contribution
                    </button>

                </div>

            
            </div>

            <div class="goal-card">

                <div class="goal-card-header">

                    <h3>Vacation Trip</h3>

                    <div>
                        <span class="goal-status">
                            <i class="bi bi-arrow-repeat"></i>In Progress
                        </span>

                        <button class="goal-action">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                    </div>

                </div>

                <div class="goal-body">

                    <div class="goal-progress-wrap">

                        <canvas
                            class="goal-chart"
                            data-percentage="35">
                        </canvas>

                        <div class="goal-percent">
                            35%
                        </div>

                    </div>

                    <div class="goal-summary">

                        <div class="goal-metric">

                            <div class="goal-metric-icon saved-icon">
                                <i class="bi bi-piggy-bank"></i>
                            </div>

                            <div>
                                <span>Saved</span>
                                <strong>70,000 MMK</strong>
                            </div>

                        </div>

                        <div class="goal-metric">

                            <div class="goal-metric-icon target-icon">
                                <i class="bi bi-bullseye"></i>
                            </div>

                            <div>
                                <span>Target</span>
                                <strong>2,000,000 MMK</strong>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="goal-date">

                    <span>Target: Jun 30, 2027</span>

                    <span class="goal-warning">
                        198d left
                    </span>

                </div>

                <p class="goal-remaining">
                    1,300,000 MMK remaining
                </p>

                <button type="button" class="goal-contribute-btn" data-goal='goal3'>
                    <i class="bi bi-wallet2"></i>Add Contribution
                </button>
                <div class="goal-contribution-panel" id="goal3">

                    <div class="goal-contribution-header">

                        <strong>Add Contribution</strong>

                        <button
                            class="close-contribution"
                            data-close="goal3">

                            <i class="bi bi-x"></i>

                        </button>

                    </div>

                    <div class="goal-name-box">
                        Vacation Trip
                    </div>

                    <div class="goal-contribution-grid">

                        <div class="goal-field">
                            <label>Amount (MMK)</label>
                            <input type="number"
                                placeholder="e.g. 50000">
                        </div>

                        <div class="goal-field">
                            <label>Date</label>
                            <input type="date">
                        </div>

                    </div>

                    <button class="btn-dashboard-primary save-contribution-btn">
                        Save Contribution
                    </button>

                </div>

            </div>

        </div>

    </main>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>