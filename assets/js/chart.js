const incomeExpenseChart = document.getElementById('incomeExpenseChart');

if (incomeExpenseChart) {
    new Chart(incomeExpenseChart, {
        type: 'bar',
        data: {
            labels: ['Mar','Apr','May','Jun','Jul','Aug'],
            datasets: [
                {
                    label: 'Income',
                    data: [1200,1650,1500,1800,1500,1950],
                    backgroundColor: '#2e6b4e',
                    borderRadius: 8
                },
                {
                    label: 'Expenses',
                    data: [700,850,800,920,730,880],
                    backgroundColor: '#f26b4d',
                    borderRadius: 8
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'top'
                }
            },

            scales: {
                x: {
                    grid: {
                        display: false
                    }
                },

                y: {
                    beginAtZero: true,

                    ticks: {
                        callback: function(value) {
                            return value + 'K';
                        }
                    }
                }
            }
        }
    });

}

const categoryChart = document.getElementById('categoryChart');

if (categoryChart) {
    new Chart(categoryChart, {
        type: 'doughnut',
        data: {
            labels: [
                'Housing',
                'Food',
                'Transport',
                'Bills',
                'Other'
            ],
            datasets: [{
                data: [35,25,15,15,10],
                backgroundColor: [
                    '#2e6b4e',
                    '#4c8c68',
                    '#f5c451',
                    '#f26b4d',
                    '#dcebdd'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            aspectRatio: 1,

            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
}

document
.querySelectorAll('.budget-chart')
.forEach(chart => {

    const percentage =
    parseInt(chart.dataset.percentage);

    new Chart(chart,{
        type:'doughnut',

        data:{
            datasets:[{
                data:[
                    percentage,
                    100 - percentage
                ],
                backgroundColor:[
                    '#2e6b4e',
                    '#e5e7eb'
                ],
                borderWidth:0
            }]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,

            cutout:'80%',

            plugins:{
                legend:{
                    display:false
                },
                tooltip:{
                    enabled:false
                }
            }
        }
    });

});


const goalForm =
document.getElementById('goalFormPanel');

const openGoal =
document.getElementById('openGoalForm');

const cancelGoal =
document.getElementById('cancelGoal');

if(openGoal && goalForm){

    openGoal.addEventListener('click',()=>{

        goalForm.classList.toggle('show');

    });

}

if(cancelGoal && goalForm){

    cancelGoal.addEventListener('click',()=>{

        goalForm.classList.remove('show');

    });

}

document
.querySelectorAll('.goal-chart')
.forEach(chart => {

    const percentage =
    parseInt(chart.dataset.percentage);

    new Chart(chart,{
        type:'doughnut',

        data:{
            datasets:[{
                data:[
                    percentage,
                    100 - percentage
                ],
                backgroundColor:[
                    '#2E6B4E',
                    '#E8E5DC'
                ],
                borderWidth:0
            }]
        },

        options:{
            responsive:true,
            maintainAspectRatio:false,
            cutout:'80%',
            plugins:{
                legend:{
                    display:false
                },
                tooltip:{
                    enabled:false
                }
            }
        }
    });

});