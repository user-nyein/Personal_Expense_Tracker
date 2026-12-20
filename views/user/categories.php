<?php
$currentPage = 'categories';
$pageTitle = 'Categories | Tally';
include __DIR__ . '/../layouts/header.php';
?>

<div class="dashboard-layout">
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="dashboard-content">
        <?php include __DIR__ . '/../layouts/topbar.php'; ?>

        <div class="page-heading">
            <h1>Categories</h1>
            <p>Organize your transactions with your own categories.</p>
        </div>

        <div class="categories-grid">
            <section class="category-panel" data-category-type="income">
                <div class="category-panel-header">
                    <div class="category-panel-title">
                        <div class="category-heading-icon category-income-icon">
                            <i class="bi bi-arrow-down-left"></i>
                        </div>
                        <div>
                            <h2>Income Categories</h2>
                            <span class="category-count">4 categories</span>
                        </div>
                    </div>

                    <button type="button" class="btn-dashboard-primary add-category-btn" aria-expanded="false">
                        <i class="bi bi-plus-lg"></i>
                        Add Category
                    </button>
                </div>

                <form class="category-add-form" hidden>
                    <div class="category-form-heading">
                        <div>
                            <h3>New Income Category</h3>
                            <p>Create a category to organize your income.</p>
                        </div>
                        <span class="category-form-type income-type">INCOME</span>
                    </div>

                    <label for="incomeCategoryName">Category name</label>

                    <div class="category-input-row">
                        <input
                            type="text"
                            id="incomeCategoryName"
                            name="category_name"
                            placeholder="e.g. Scholarship"
                            maxlength="50"
                            required
                        >

                        <button type="submit" class="category-save-btn" aria-label="Save income category">
                            <i class="bi bi-check-lg"></i>
                        </button>

                        <button type="button" class="category-cancel-btn" aria-label="Cancel">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <div class="category-color-field">
                        <div>
                            <label for="incomeCategoryColor">Category color</label>
                            <p>Choose a color to identify this category.</p>
                        </div>

                        <div class="category-color-control">
                            <input
                                type="color"
                                id="incomeCategoryColor"
                                name="category_color"
                                value="#43866A"
                            >
                            <span class="category-color-hex">#43866A</span>
                        </div>
                    </div>

                    <p class="category-form-error" role="alert" hidden></p>
                </form>

                <div class="category-panel-body">
                    <div class="category-section">
                        <div class="category-section-label">
                            <span>System Defaults</span>
                            <i class="bi bi-lock"></i>
                        </div>

                        <div class="category-items">
                            <div class="category-item-row">
                                <div class="category-item-name">
                                    <span class="category-small-icon"><i class="bi bi-briefcase"></i></span>
                                    <span>Salary</span>
                                </div>
                                <span class="category-default-badge">Default</span>
                            </div>

                            <div class="category-item-row">
                                <div class="category-item-name">
                                    <span class="category-small-icon"><i class="bi bi-laptop"></i></span>
                                    <span>Freelance</span>
                                </div>
                                <span class="category-default-badge">Default</span>
                            </div>

                            <div class="category-item-row">
                                <div class="category-item-name">
                                    <span class="category-small-icon"><i class="bi bi-graph-up-arrow"></i></span>
                                    <span>Investment</span>
                                </div>
                                <span class="category-default-badge">Default</span>
                            </div>

                            <div class="category-item-row">
                                <div class="category-item-name">
                                    <span class="category-small-icon"><i class="bi bi-wallet2"></i></span>
                                    <span>Other Income</span>
                                </div>
                                <span class="category-default-badge">Default</span>
                            </div>
                        </div>
                    </div>

                    <div class="category-section category-personal-section">
                        <div class="category-section-label">
                            <span>My Categories</span>
                            <span class="personal-category-count">0 custom</span>
                        </div>

                        <div class="personal-category-list"></div>

                        <div class="category-empty">
                            <i class="bi bi-folder-plus"></i>
                            <span>No personal categories yet.</span>
                            <small>Use Add Category to create one.</small>
                        </div>
                    </div>
                </div>
            </section>

            <section class="category-panel" data-category-type="expense">
                <div class="category-panel-header">
                    <div class="category-panel-title">
                        <div class="category-heading-icon category-expense-icon">
                            <i class="bi bi-arrow-up-right"></i>
                        </div>
                        <div>
                            <h2>Expense Categories</h2>
                            <span class="category-count">10 categories</span>
                        </div>
                    </div>

                    <button type="button" class="btn-dashboard-primary add-category-btn" aria-expanded="false">
                        <i class="bi bi-plus-lg"></i>
                        Add Category
                    </button>
                </div>

                <form class="category-add-form" hidden>
                    <div class="category-form-heading">
                        <div>
                            <h3>New Expense Category</h3>
                            <p>Create a category to organize your expenses.</p>
                        </div>
                        <span class="category-form-type income-type">EXPENSE</span>
                    </div>

                    <label for="incomeCategoryName">Category name</label>

                    <div class="category-input-row">
                        <input
                            type="text"
                            id="expenseCategoryName"
                            name="category_name"
                            placeholder="e.g. Scholarship"
                            maxlength="50"
                            required
                        >

                        <button type="submit" class="category-save-btn" aria-label="Save expense category">
                            <i class="bi bi-check-lg"></i>
                        </button>

                        <button type="button" class="category-cancel-btn" aria-label="Cancel">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <div class="category-color-field">
                        <div>
                            <label for="incomeCategoryColor">Category color</label>
                            <p>Choose a color to identify this category.</p>
                        </div>

                        <div class="category-color-control">
                            <input
                                type="color"
                                id="expenseCategoryColor"
                                name="category_color"
                                value="#43866A"
                            >
                            <span class="category-color-hex">#43866A</span>
                        </div>
                    </div>

                    <p class="category-form-error" role="alert" hidden></p>
                </form>

                <div class="category-panel-body">
                    <div class="category-section">
                        <div class="category-section-label">
                            <span>System Defaults</span>
                            <i class="bi bi-lock"></i>
                        </div>

                        <div class="category-items">
                            <div class="category-item-row">
                                <div class="category-item-name">
                                    <span class="category-small-icon"><i class="bi bi-cup-hot"></i></span>
                                    <span>Food &amp; Dining</span>
                                </div>
                                <span class="category-default-badge">Default</span>
                            </div>

                            <div class="category-item-row">
                                <div class="category-item-name">
                                    <span class="category-small-icon"><i class="bi bi-car-front"></i></span>
                                    <span>Transport</span>
                                </div>
                                <span class="category-default-badge">Default</span>
                            </div>

                            <div class="category-item-row">
                                <div class="category-item-name">
                                    <span class="category-small-icon"><i class="bi bi-controller"></i></span>
                                    <span>Entertainment</span>
                                </div>
                                <span class="category-default-badge">Default</span>
                            </div>

                            <div class="category-item-row">
                                <div class="category-item-name">
                                    <span class="category-small-icon"><i class="bi bi-lightning-charge"></i></span>
                                    <span>Utilities</span>
                                </div>
                                <span class="category-default-badge">Default</span>
                            </div>

                            <div class="category-item-row">
                                <div class="category-item-name">
                                    <span class="category-small-icon"><i class="bi bi-heart-pulse"></i></span>
                                    <span>Health &amp; Fitness</span>
                                </div>
                                <span class="category-default-badge">Default</span>
                            </div>

                            <div class="category-item-row">
                                <div class="category-item-name">
                                    <span class="category-small-icon"><i class="bi bi-bag"></i></span>
                                    <span>Shopping</span>
                                </div>
                                <span class="category-default-badge">Default</span>
                            </div>

                            <div class="category-item-row">
                                <div class="category-item-name">
                                    <span class="category-small-icon"><i class="bi bi-house"></i></span>
                                    <span>Housing</span>
                                </div>
                                <span class="category-default-badge">Default</span>
                            </div>

                            <div class="category-item-row">
                                <div class="category-item-name">
                                    <span class="category-small-icon"><i class="bi bi-mortarboard"></i></span>
                                    <span>Education</span>
                                </div>
                                <span class="category-default-badge">Default</span>
                            </div>

                            <div class="category-item-row">
                                <div class="category-item-name">
                                    <span class="category-small-icon"><i class="bi bi-cup-straw"></i></span>
                                    <span>Coffee</span>
                                </div>
                                <span class="category-default-badge">Default</span>
                            </div>

                            <div class="category-item-row">
                                <div class="category-item-name">
                                    <span class="category-small-icon"><i class="bi bi-shield-check"></i></span>
                                    <span>Insurance</span>
                                </div>
                                <span class="category-default-badge">Default</span>
                            </div>
                        </div>
                    </div>

                    <div class="category-section category-personal-section">
                        <div class="category-section-label">
                            <span>My Categories</span>
                            <span class="personal-category-count">0 custom</span>
                        </div>

                        <div class="personal-category-list"></div>

                        <div class="category-empty">
                            <i class="bi bi-folder-plus"></i>
                            <span>No personal categories yet.</span>
                            <small>Use Add Category to create one.</small>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>