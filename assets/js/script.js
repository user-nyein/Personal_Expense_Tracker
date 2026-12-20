
document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.transaction-tab');
    const panels = document.querySelectorAll('.transaction-panel');

    tabs.forEach(tab => {

        tab.addEventListener('click', () => {

            tabs.forEach(t => t.classList.remove('active'));
            panels.forEach(panel => panel.classList.remove('active'));

            tab.classList.add('active');

            const target = document.getElementById(tab.dataset.target);

            if (target) {
                target.classList.add('active');
            }

        });

    });



    const transactionModal = document.getElementById('transactionModal');
    const scheduleModal = document.getElementById('scheduleModal');

    const openTransactionModal = document.getElementById('openTransactionModal');
    const openScheduleModal = document.getElementById('openScheduleModal');

    if (openTransactionModal && transactionModal) {
        openTransactionModal.addEventListener('click', () => {
            transactionModal.classList.add('show');
        });
    }

    if (openScheduleModal && scheduleModal) {
        openScheduleModal.addEventListener('click', () => {
            scheduleModal.classList.add('show');
        });
    }

    document.querySelectorAll('.modal-close, .modal-close-btn')
        .forEach(btn => {

            btn.addEventListener('click', () => {

                if (transactionModal) {
                    transactionModal.classList.remove('show');
                }

                if (scheduleModal) {
                    scheduleModal.classList.remove('show');
                }

            });

        });


    const transactionButtons = document.querySelectorAll('.type-btn');
    const expenseFields = document.getElementById('expenseFields');

    transactionButtons.forEach(button => {

        button.addEventListener('click', () => {

            transactionButtons.forEach(btn => btn.classList.remove('active'));

            button.classList.add('active');

            if (expenseFields) {
                expenseFields.classList.toggle(
                    'hidden',
                    button.dataset.type === 'income'
                );
            }

        });

    });

    [transactionModal, scheduleModal].forEach(modal => {

        if (modal) {
            modal.addEventListener('click', (e) => {

                if (e.target === modal) {
                    modal.classList.remove('show');
                }

            });
        }

    });

    const openBudget = document.getElementById('openBudgetForm');
    const budgetForm = document.getElementById('budgetFormPanel');
    const cancelBudget = document.getElementById('cancelBudget');

    if (openBudget && budgetForm) {

        openBudget.addEventListener('click', () => {

            budgetForm.classList.toggle('show');

        });

    }

    if (cancelBudget && budgetForm) {

        cancelBudget.addEventListener('click', () => {

            budgetForm.classList.remove('show');

        });

    }

    document.querySelectorAll('.goal-contribute-btn').forEach(button => {
        button.addEventListener('click', () => {
            const targetId = button.dataset.goal;
            const target = document.getElementById(targetId);

            if (target) {
                target.classList.toggle('show');
            }
        });
    });

    document.querySelectorAll('.close-contribution').forEach(button => {
        button.addEventListener('click', () => {
            const targetId = button.dataset.close;
            const target = document.getElementById(targetId);

            if (target) {
                target.classList.remove('show');
            }
        });
    });


    const form = document.getElementById('registerForm');

    if (form) {
        const step1 = document.getElementById('registerStep1');
        const step2 = document.getElementById('registerStep2');

        const continueBtn = document.getElementById('continueRegister');
        const backBtn = document.getElementById('backRegister');

        const errorBox = document.getElementById('registerError');

        const indicator1 = document.getElementById('stepIndicator1');
        const indicator2 = document.getElementById('stepIndicator2');

        const firstFields = step1.querySelectorAll('input');
        const secondFields = step2.querySelectorAll('input, select');

        let accountChecked = false;

        function showStep(number) {

            const first = number === 1;

            step1.hidden = !first;
            step2.hidden = first;

            indicator1.classList.toggle('active', first);
            indicator2.classList.toggle('active', !first);

            secondFields.forEach(field => {
                field.disabled = first;
            });
        }

        continueBtn.addEventListener('click', async () => {
            errorBox.hidden = true;
            for (const field of firstFields) {

                if (!field.checkValidity()) {
                    field.reportValidity();
                    return;
                }
            }

            continueBtn.disabled = true;
            try {
                const data = new FormData(form);
                data.set('action', 'check_account');
                const response = await fetch(
                    '../../controllers/AuthController.php',
                    {
                        method: 'POST',
                        body: data
                    }
                );
                if (!response.ok) {
                    throw new Error('Request failed');
                }

                const result = await response.json();
                if (result.success) {
                    accountChecked = true;
                    showStep(2);

                } else {
                    errorBox.textContent =
                        result.message || 'Please check your details.';
                    errorBox.hidden = false;
                }
            } catch (error) {
                console.error(error);
                errorBox.textContent =
                    'Unable to validate your account details.';
                errorBox.hidden = false;
            } finally {
                continueBtn.disabled = false;
            }
        });

        backBtn.addEventListener('click', () => {
            accountChecked = false;
            showStep(1);

        });

        firstFields.forEach(field => {
            field.addEventListener('input', () => {
                accountChecked = false;
            });
        });

        form.addEventListener('submit', event => {
            if (!accountChecked) {
                event.preventDefault();
                showStep(1);
            }
        });
        showStep(1);
    }


    document.querySelectorAll('.password-toggle').forEach(button => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.target);
            const icon = button.querySelector('i');

            if(input.type === 'password'){
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
                button.setAttribute('aria-label', 'Hide password');
            }else{
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
                button.setAttribute('aria-label', 'Show password');
            }
        });
    });


    // Notifications
    const notificationList = document.getElementById('notificationsList');

    if (notificationList) {
        const notificationTabs = document.querySelectorAll('.notification-tab');
        const notificationRows = notificationList.querySelectorAll('.notification-row');
        const unreadOnly = document.getElementById('unreadOnly');
        const unreadCount = document.getElementById('unreadCount');
        const markAllBtn = document.getElementById('markAllRead');
        const emptyState = document.getElementById('notificationsEmpty');

        let currentFilter = 'all';

        function updateCount() {
            const count = [...notificationRows].filter(
                row => row.dataset.read === 'false'
            ).length;

            unreadCount.textContent = count;
            markAllBtn.disabled = count === 0;
        }

        function filterNotifications() {
            let visibleCount = 0;

            notificationRows.forEach(row => {
                const categoryMatch =
                    currentFilter === 'all' ||
                    row.dataset.category === currentFilter;

                const unreadMatch =
                    !unreadOnly.checked ||
                    row.dataset.read === 'false';

                const visible = categoryMatch && unreadMatch;

                row.hidden = !visible;

                if (visible) visibleCount++;
            });

            emptyState.hidden = visibleCount !== 0;
        }

        function markAsRead(row) {
            if (row.dataset.read === 'true') return;

            row.dataset.read = 'true';
            row.classList.remove('unread');
            row.classList.add('read');

            const dot = row.querySelector('.unread-dot');
            if (dot) dot.remove();

            const button = row.querySelector('.mark-read-btn');

            if (button) {
                const label = document.createElement('span');
                label.className = 'read-label';
                label.textContent = 'Read';
                button.replaceWith(label);
            }
        }

        notificationTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                notificationTabs.forEach(item => {
                    item.classList.remove('active');
                    item.setAttribute('aria-pressed', 'false');
                });

                tab.classList.add('active');
                tab.setAttribute('aria-pressed', 'true');

                currentFilter = tab.dataset.filter;
                filterNotifications();
            });
        });

        unreadOnly.addEventListener('change', filterNotifications);

        notificationList.addEventListener('click', event => {
            const button = event.target.closest('.mark-read-btn');
            if (!button) return;

            const row = button.closest('.notification-row');

            if (row) {
                markAsRead(row);
                updateCount();
                filterNotifications();
            }
        });

        markAllBtn.addEventListener('click', () => {
            notificationRows.forEach(markAsRead);

            updateCount();
            filterNotifications();
        });

        updateCount();
        filterNotifications();
    }

   
// Categories
    const categoryPanels = document.querySelectorAll('.category-panel');

    categoryPanels.forEach(panel => {
        const toggleBtn = panel.querySelector('.add-category-btn');
        const form = panel.querySelector('.category-add-form');
        const input = form?.querySelector('input[name="category_name"]');
        const cancelBtn = form?.querySelector('.category-cancel-btn');
        const errorBox = form?.querySelector('.category-form-error');
        const personalList = panel.querySelector('.personal-category-list');
        const emptyState = panel.querySelector('.category-empty');
        const personalCount = panel.querySelector('.personal-category-count');
        const totalCount = panel.querySelector('.category-count');
        const colorInput = form?.querySelector('input[name="category_color"]');
        const colorHex = form?.querySelector('.category-color-hex');

        if (!toggleBtn || !form || !input || !cancelBtn ||
            !errorBox || !personalList || !emptyState ||
            !personalCount || !totalCount || !colorInput || !colorHex
        ) {
            console.error('Category form elements are missing:', panel);
            return;
        }

        const defaultColors = [
            'green', 'blue', 'orange', 'purple', 'red',
            'yellow'
        ];

        const defaultRows = panel.querySelectorAll(
            '.category-items .category-item-row'
        );

        const defaultCount = defaultRows.length;

        defaultRows.forEach((row, index) => {
            row.classList.add(
                `color-${defaultColors[index % defaultColors.length]}`
            );
        });

        function updateColorPreview() {
            colorHex.textContent = colorInput.value.toUpperCase();
        }

        colorInput.addEventListener('input', updateColorPreview);
        colorInput.addEventListener('change', updateColorPreview);

        function toggleForm(show) {
            form.hidden = !show;
            toggleBtn.setAttribute('aria-expanded', String(show));

            if (show) {
                updateColorPreview();
                input.focus();
            } else {
                form.reset();
                errorBox.hidden = true;
                errorBox.textContent = '';
                updateColorPreview();
            }
        }

        function updateCount() {
            const count = personalList.querySelectorAll(
                '.category-item-row'
            ).length;

            personalCount.textContent = `${count} custom`;
            totalCount.textContent = `${defaultCount + count} categories`;
            emptyState.hidden = count > 0;
        }

        toggleBtn.addEventListener('click', () => {
            toggleForm(form.hidden);
        });

        cancelBtn.addEventListener('click', () => {
            toggleForm(false);
            toggleBtn.focus();
        });

        form.addEventListener('submit', event => {
            event.preventDefault();
            const name = input.value.trim();
            const color = colorInput.value;
            errorBox.hidden = true;
            errorBox.textContent = '';
            if (!name) {
                errorBox.textContent = 'Please enter a category name.';
                errorBox.hidden = false;
                input.focus();
                return;
            }

            if (name.length > 50) {
                errorBox.textContent = 'Category name cannot exceed 50 characters.';
                errorBox.hidden = false;
                input.focus();
                return;
            }

            const existingNames = panel.querySelectorAll(
                '.category-item-name span'
            );

            const duplicate = Array.from(existingNames).some(item =>
                item.textContent.trim().toLowerCase() === name.toLowerCase()
            );

            if (duplicate) {
                errorBox.textContent = 'This category already exists.';
                errorBox.hidden = false;
                input.focus();
                return;
            }

            const row = document.createElement('div');
            row.className = 'category-item-row';
            row.style.setProperty('--category-color', color);

            const itemName = document.createElement('div');
            itemName.className = 'category-item-name';

            const text = document.createElement('span');
            text.textContent = name;

            itemName.appendChild(text);

            const actions = document.createElement('div');
            actions.className = 'category-personal-actions';

            const badge = document.createElement('span');
            badge.className = 'category-personal-badge';
            badge.textContent = 'Custom';

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'category-remove-btn';
            removeBtn.setAttribute('aria-label', `Remove ${name}`);
            removeBtn.title = `Remove ${name}`;
            removeBtn.innerHTML = '<i class="bi bi-trash3"></i>';

            actions.append(badge, removeBtn);
            row.append(itemName, actions);

            personalList.appendChild(row);

            updateCount();
            toggleForm(false);
        });

        personalList.addEventListener('click', event => {
            const button = event.target.closest('.category-remove-btn');
            if (!button || !personalList.contains(button)) return;
            const row = button.closest('.category-item-row');
            if (!row) return;
            row.remove();
            updateCount();
        });

        updateColorPreview();
        updateCount();
    });

});
