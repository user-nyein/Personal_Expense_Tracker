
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

});
