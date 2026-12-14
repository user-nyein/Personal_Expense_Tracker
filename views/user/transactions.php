<?php
$currentPage ='transactions';
include __DIR__.'/../layouts/header.php';

?>

<div class="dashboard-layout">

    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="dashboard-content">
        <?php include __DIR__.'/../layouts/topbar.php'; ?>
        <div class="page-heading">

            <h1>Transactions</h1>

            <p>
                Manage your income and expense records.
            </p>

        </div>
        <div class="transactions-header">

            <div class="transaction-tabs">
                <button class="transaction-tab active"
                    data-target="history-panel">
                    Transactions History
                </button>

                <button class="transaction-tab"
                    data-target="recurring-panel">
                    Recurring Schedules
                </button>

            </div>

            <div class="transactions-actions">

                <button class="btn-dashboard-primary">
                    <i class="bi bi-download"></i>
                    Export CSV
                </button>

                <button class="btn-dashboard-secondary" id="openTransactionModal">
                    <i class="bi bi-plus-lg"></i>
                    Add Transaction
                </button>

            </div>

        </div>

        <div id="history-panel" class="transaction-panel active">

            <div class="filter-card">

                <input type="text"
                    placeholder="Search transactions"
                    class="filter-input">

                <select class="filter-select">
                    <option>All Types</option>
                </select>

                <select class="filter-select">
                    <option>All Categories</option>
                </select>

                <input type="date"
                    class="filter-select">

            </div>

            <div class="table-card">

                <table class="transaction-table">

                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Category</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Receipt</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td><span class="badge-expense">Expense</span></td>
                            <td>Shopping</td>
                            <td>Aug 22, 2026</td>
                            <td class="expense-text">-55,000 MMK</td>
                            <td>-</td>
                        </tr>

                        <tr>
                            <td><span class="badge-expense">Expense</span></td>
                            <td>Food & Dining</td>
                            <td>Aug 20, 2026</td>
                            <td class="expense-text">-22,000 MMK</td>
                            <td>-</td>
                        </tr>

                        <tr>
                            <td><span class="badge-income">Income</span></td>
                            <td>Freelance</td>
                            <td>Aug 05, 2026</td>
                            <td class="income-text">+450,000 MMK</td>
                            <td>Attached</td>
                        </tr>

                        <tr>
                            <td><span class="badge-income">Income</span></td>
                            <td>Salary</td>
                            <td>Aug 01, 2026</td>
                            <td class="income-text">+1,500,000 MMK</td>
                            <td>-</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        <div id="recurring-panel" class="transaction-panel">
            <div class="recurring-header">

                <button class="btn-dashboard-primary" id="openScheduleModal">
                    <i class="bi bi-plus-lg"></i>
                    Add Recurring Schedule
                </button>

            </div>

            <div class="table-card">

                <table class="transaction-table">

                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Frequency</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Next Due</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>Housing</td>
                            <td class="expense-text">350,000 MMK</td>
                            <td><span class="frequency-pill">Monthly</span></td>
                            <td>Jan 1, 2026</td>
                            <td>Ongoing</td>
                            <td><strong>Sep 1, 2026</strong></td>
                            <td>
                                <span class="status-pill active">
                                    Active
                                </span>
                            </td>
                            <td>
                                <i class="bi bi-three-dots-vertical"></i>
                            </td>
                        </tr>

                        <tr>
                            <td>Entertainment</td>
                            <td class="expense-text">12,000 MMK</td>
                            <td><span class="frequency-pill">Monthly</span></td>
                            <td>Jan 5, 2026</td>
                            <td>Ongoing</td>
                            <td><strong>Sep 5, 2026</strong></td>
                            <td>
                                <span class="status-pill active">
                                    Active
                                </span>
                            </td>
                            <td>
                                <i class="bi bi-three-dots-vertical"></i>
                            </td>
                        </tr>

                        <tr>
                            <td>Insurance</td>
                            <td class="expense-text">960,000 MMK</td>
                            <td><span class="frequency-pill yearly">Yearly</span></td>
                            <td>Jan 15, 2026</td>
                            <td>Ongoing</td>
                            <td><strong>Jan 15, 2027</strong></td>
                            <td>
                                <span class="status-pill active">
                                    Active
                                </span>
                            </td>
                            <td>
                                <i class="bi bi-three-dots-vertical"></i>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        <div class="modal-overlay" id="transactionModal">
            <div class="transaction-modal">

                <div class="modal-top">
                    <h3>Add Transaction</h3>

                    <button class="modal-close" data-close="transactionModal">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <div class="type-switch">
                    <button
                        type="button"
                        class="type-btn active"
                        data-type="expense">

                        Expense

                    </button>

                    <button
                        type="button"
                        class="type-btn"
                        data-type="income">

                        Income

                    </button>

                </div>

                <form class="transaction-form">

                    <div class="modal-form-group">

                        <label>AMOUNT (MMK)</label>

                        <input type="number"
                            placeholder="e.g. 150,000">

                    </div>

                    <div class="modal-form-group">

                        <label>CATEGORY</label>

                        <select>
                            <option>Search or select...</option>
                        </select>

                    </div>

                    <div class="modal-form-group">

                        <label>DATE</label>

                        <input type="date">

                    </div>

                    <div id="expenseFields">

                        <div class="modal-group">

                            <label>
                                ATTACH RECEIPT
                                <span>optional</span>
                            </label>

                            <div class="upload-area">
                                <i class="bi bi-upload"></i>
                                Upload image or PDF
                            </div>

                        </div>

                        <div class="recurring-card">

                            <div>

                                <strong>
                                    Set as Recurring Expense
                                </strong>

                                <p>
                                    Automatically create future transactions.
                                </p>

                            </div>

                            <input type="checkbox">

                        </div>

                    </div>

                    <div class="modal-actions">

                        <button type="button"
                            class="btn-modal-secondary">
                            Cancel
                        </button>

                        <button type="submit"
                            class="btn-modal-primary">
                            Save Transaction
                        </button>

                    </div>

                </form>

            </div>
        </div>

        <div class="modal-overlay" id="scheduleModal">

            <div class="transaction-modal recurring-modal">

                <div class="modal-top">
                    <div>

                        <h3>New Recurring Schedule</h3>

                        <p>
                            Create an automatic expense schedule.
                        </p>

                    </div>

                    <button class="modal-close"
                        data-close="scheduleModal">
                        <i class="bi bi-x-lg"></i>
                    </button>

                </div>

                <form>

                    <div class="recurring-grid">

                        <div class="modal-form-group">
                            <label>Category</label>
                            <select>
                                <option>Select category</option>
                            </select>
                        </div>

                        <div class="modal-form-group">
                            <label>Amount (MMK)</label>
                            <input type="number">
                        </div>

                        <div class="modal-form-group">
                            <label>Frequency</label>
                            <select>
                                <option>Monthly</option>
                                <option>Yearly</option>
                            </select>
                        </div>

                        <div class="modal-form-group">
                            <label>Start Date</label>
                            <input type="date">
                        </div>

                        <div class="modal-form-group">
                            <label>End Date</label>
                            <input type="date">
                        </div>

                        <div class="modal-form-group">
                            <label>Next Due Date</label>
                            <input type="date">
                        </div>

                    </div>

                    <div class="recurring-info">

                        <i class="bi bi-calendar-event"></i>

                        <span>
                            On each due date, Tally automatically creates a linked transaction and updates the next due date.
                        </span>

                    </div>

                    <div class="modal-actions">

                        <button type="button"
                            class="btn-modal-secondary">
                            Cancel
                        </button>

                        <button type="submit"
                            class="btn-modal-primary">
                            Save Schedule
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </main>
</div>
<?php include __DIR__.'/../layouts/footer.php'; ?>