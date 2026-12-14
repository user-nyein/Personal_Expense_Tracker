<?php
$currentPage = 'budgets';
include __DIR__ . '/../layouts/header.php';
?>

<div class="dashboard-layout">

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="dashboard-content">

        <?php include __DIR__ . '/../layouts/topbar.php'; ?>

        <div class="budget-heading">

            <div class="page-heading">

                <h1>Budgets</h1>
                <p>
                    Monitor spending limits and budget progress.
                </p>

            </div>

            <div class="budget-toolbar">
                <button type="button" id="openBudgetForm" class="btn-dashboard-primary">
                    <i class="bi bi-plus-lg"></i>
                    Create Budget
                </button>

            </div>

        </div>

        <div class="budget-form-panel" id="budgetFormPanel">

            <div class="budget-form-header">
                <h3>New Budget</h3>
            </div>

            <form>

                <div class="budget-form-grid">

                    <div class="budget-field">
                        <label>CATEGORY</label>

                        <select>
                            <option>Select...</option>
                            <option>Food & Dining</option>
                            <option>Transport</option>
                            <option>Shopping</option>
                        </select>
                    </div>

                    <div class="budget-field">
                        <label>SPENDING LIMIT (MMK)</label>

                        <input
                            type="number"
                            placeholder="e.g. 300000">
                    </div>

                    <div class="budget-field">
                        <label>PERIOD TYPE</label>

                        <select>
                            <option>Monthly</option>
                            <option>Yearly</option>
                        </select>
                    </div>

                    <div class="budget-field">
                        <label>START</label>
                        <input type="date">
                    </div>

                    <div class="budget-field">
                        <label>END</label>
                        <input type="date">
                    </div>

                </div>

                <div class="budget-form-actions">

                    <button
                        type="button"
                        id="cancelBudget"
                        class="btn-dashboard-secondary">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        class="btn-dashboard-primary">

                        Save Budget

                    </button>

                </div>

            </form>

        </div>

        <div class="budget-grid">

            <div class="budget-card">

                <button class="budget-action">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <div class="budget-top">

                    <div class="budget-progress-wrap">

                        <canvas
                            class="budget-chart"
                            data-percentage="62">
                        </canvas>

                        <div class="budget-progress-label">
                            62%
                        </div>

                    </div>

                    <div class="budget-info">

                        <h3>Food & Dining</h3>

                        <div class="budget-meta">
                            <span class="budget-pill">
                                Monthly
                            </span>

                            <small>
                                Aug 1, 2026 - Aug 31, 2026
                            </small>
                        </div>

                    </div>

                </div>

                <div class="budget-bottom">

                    <div>
                        <span>Spent</span>
                        <strong>187,000 MMK</strong>
                    </div>

                    <div>
                        <span>Limit</span>
                        <strong>300,000 MMK</strong>
                    </div>

                </div>

                <div class="budget-footer">
                    113,000 MMK remaining
                </div>

            </div>

            <div class="budget-card">

                <button class="budget-action">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <div class="budget-top">

                    <div class="budget-progress-wrap">
                        <canvas
                            class="budget-chart"
                            data-percentage="25">
                        </canvas>

                        <div class="budget-progress-label">
                            25%
                        </div>

                    </div>

                    <div class="budget-info">

                        <h3>Transport</h3>

                        <div class="budget-meta">
                            <span class="budget-pill">
                                Monthly
                            </span>

                            <small>
                                Aug 1, 2026 - Aug 31, 2026
                            </small>
                        </div>

                    </div>

                </div>

                <div class="budget-bottom">

                    <div>
                        <span>Spent</span>
                        <strong>25,000 MMK</strong>
                    </div>

                    <div>
                        <span>Limit</span>
                        <strong>100,000 MMK</strong>
                    </div>

                </div>

                <div class="budget-footer">
                    75,000 MMK remaining
                </div>

            </div>

            <div class="budget-card">

                <button class="budget-action">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <div class="budget-top">

                    <div class="budget-progress-wrap">

                        <canvas
                            class="budget-chart"
                            data-percentage="71">
                        </canvas>

                        <div class="budget-progress-label">
                            71%
                        </div>

                    </div>

                    <div class="budget-info">

                        <h3>Entertainment</h3>

                        <div class="budget-meta">
                            <span class="budget-pill">
                                Monthly
                            </span>

                            <small>
                                Aug 1, 2026 - Aug 31, 2026
                            </small>
                        </div>

                    </div>

                </div>

                <div class="budget-bottom">

                    <div>
                        <span>Spent</span>
                        <strong>57,000 MMK</strong>
                    </div>

                    <div>
                        <span>Limit</span>
                        <strong>80,000 MMK</strong>
                    </div>

                </div>

                <div class="budget-footer">
                    23,000 MMK remaining
                </div>

            </div>

            <div class="budget-card">

                <button class="budget-action">
                    <i class="bi bi-three-dots-vertical"></i>
                </button>

                <div class="budget-top">

                    <div class="budget-progress-wrap">

                        <canvas
                            class="budget-chart"
                            data-percentage="43">
                        </canvas>

                        <div class="budget-progress-label">
                            43%
                        </div>

                    </div>

                    <div class="budget-info">

                        <h3>Utilities</h3>

                        <div class="budget-meta">
                            <span class="budget-pill">
                                Monthly
                            </span>

                            <small>
                                Aug 1, 2026 - Aug 31, 2026
                            </small>
                        </div>

                    </div>

                </div>

                <div class="budget-bottom">

                    <div>
                        <span>Spent</span>
                        <strong>65,000 MMK</strong>
                    </div>

                    <div>
                        <span>Limit</span>
                        <strong>150,000 MMK</strong>
                    </div>

                </div>

                <div class="budget-footer">
                    85,000 MMK remaining
                </div>

            </div>

        </div>

    </main>

</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>