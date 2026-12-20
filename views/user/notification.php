<?php
$currentPage = 'notifications';
$pageTitle = 'Notifications | Tally';
include __DIR__ . '/../layouts/header.php';
?>

<div class="dashboard-layout">
    <?php include __DIR__ . '/../layouts/sidebar.php'; ?>

    <main class="dashboard-content">
        <?php include __DIR__ . '/../layouts/topbar.php'; ?>

        <div class="notifications-page">
            <div class="notifications-heading">
                <div class="page-heading">
                    <h1>Notifications</h1>
                    <p><span id="unreadCount">3</span> unread notifications</p>
                </div>

                <button type="button" class="btn-dashboard-secondary" id="markAllRead">
                    <i class="bi bi-check2-all"></i>
                    Mark all as read
                </button>
            </div>

            <div class="notifications-container">
                <div class="notifications-toolbar">
                    <div class="notification-tabs">
                        <button type="button" class="notification-tab active" data-filter="all">All</button>
                        <button type="button" class="notification-tab" data-filter="budget">Budget</button>
                        <button type="button" class="notification-tab" data-filter="saving">Saving Goal</button>
                        <button type="button" class="notification-tab" data-filter="recurring">Recurring</button>
                    </div>

                    <label class="unread-filter">
                        <input type="checkbox" id="unreadOnly">
                        <span>Unread only</span>
                    </label>
                </div>

                <div class="notifications-list" id="notificationsList">
                    <div class="notification-row read" data-category="budget" data-read="true">
                        <div class="notification-icon-row budget-icon">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>

                        <div class="notification-content">
                            <div class="notification-category budget-label">Budget</div>
                            <p>Food &amp; Dining budget reached 62% of the 300,000 MMK limit.</p>
                        </div>

                        <div class="notification-meta">
                            <span>Aug 22, 2026</span>
                            <span class="read-label">Read</span>
                        </div>
                    </div>

                    <div class="notification-row unread" data-category="budget" data-read="false">
                        <div class="notification-icon-row warning-icon">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>

                        <div class="notification-content">
                            <div class="notification-category budget-label">
                                Budget
                                <span class="unread-dot"></span>
                            </div>
                            <p>Entertainment budget reached 71% of the 80,000 MMK limit.</p>
                        </div>

                        <div class="notification-meta">
                            <span>Aug 21, 2026</span>
                            <button type="button" class="mark-read-btn">Mark as read</button>
                        </div>
                    </div>

                    <div class="notification-row unread" data-category="saving" data-read="false">
                        <div class="notification-icon-row saving-icon">
                            <i class="bi bi-bullseye"></i>
                        </div>

                        <div class="notification-content">
                            <div class="notification-category saving-label">
                                Saving Goal
                                <span class="unread-dot"></span>
                            </div>
                            <p>Emergency Fund saving goal reached 55%!</p>
                        </div>

                        <div class="notification-meta">
                            <span>Aug 20, 2026</span>
                            <button type="button" class="mark-read-btn">Mark as read</button>
                        </div>
                    </div>

                    <div class="notification-row unread" data-category="recurring" data-read="false">
                        <div class="notification-icon-row recurring-icon">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>

                        <div class="notification-content">
                            <div class="notification-category recurring-label">
                                Recurring
                                <span class="unread-dot"></span>
                            </div>
                            <p>Reminder: Monthly rent of 350,000 MMK is due in 3 days.</p>
                        </div>

                        <div class="notification-meta">
                            <span>Aug 19, 2026</span>
                            <button type="button" class="mark-read-btn">Mark as read</button>
                        </div>
                    </div>

                    <div class="notification-row read" data-category="recurring" data-read="true">
                        <div class="notification-icon-row recurring-icon">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>

                        <div class="notification-content">
                            <div class="notification-category recurring-label">Recurring</div>
                            <p>Salary received: 1,500,000 MMK. August payment confirmed.</p>
                        </div>

                        <div class="notification-meta">
                            <span>Aug 1, 2026</span>
                            <span class="read-label">Read</span>
                        </div>
                    </div>

                    <div class="notification-row read" data-category="recurring" data-read="true">
                        <div class="notification-icon-row recurring-icon">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>

                        <div class="notification-content">
                            <div class="notification-category recurring-label">Recurring</div>
                            <p>Freelance payment received: 450,000 MMK from website redesign.</p>
                        </div>

                        <div class="notification-meta">
                            <span>Aug 5, 2026</span>
                            <span class="read-label">Read</span>
                        </div>
                    </div>
                </div>

                <div class="notifications-empty" id="notificationsEmpty" hidden>
                    <div class="empty-notification-icon">
                        <i class="bi bi-bell-check"></i>
                    </div>
                    <h3>You're all caught up!</h3>
                    <p>No notifications to show here.</p>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>