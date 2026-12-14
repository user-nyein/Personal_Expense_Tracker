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
                    backgroundColor: '#6366F1',
                    borderRadius: 8
                },
                {
                    label: 'Expenses',
                    data: [700,850,800,920,730,880],
                    backgroundColor: '#0EA5E9',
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
                    '#6366F1',
                    '#0EA5E9',
                    '#10B981',
                    '#F59E0B',
                    '#EF4444'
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
                    '#1D9BF0',
                    '#E5E7EB'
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