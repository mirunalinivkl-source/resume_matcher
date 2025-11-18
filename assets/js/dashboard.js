/**
 * Dashboard JavaScript
 * Chart.js integration for analytics
 */

document.addEventListener('DOMContentLoaded', function () {
    // Load and render score chart
    const scoreChart = document.getElementById('scoreChart');

    if (scoreChart) {
        fetch('get_report_data.php')
            .then(response => response.json())
            .then(data => {
                if (data && data.length > 0) {
                    createScoreChart(data);
                }
            })
            .catch(error => {
                console.error('Error loading chart data:', error);
            });
    }
});

function createScoreChart(data) {
    const ctx = document.getElementById('scoreChart');
    if (!ctx) return;

    // Prepare data for chart
    const labels = data.map(item => item.name);
    const scores = data.map(item => parseFloat(item.score));

    // Color coding based on score using new theme
    const backgroundColors = scores.map(score => {
        if (score >= 80) return 'rgba(0, 255, 204, 0.8)'; // Accent (Chart 4)
        if (score >= 50) return 'rgba(255, 230, 0, 0.8)'; // Chart 5 (Warning)
        return 'rgba(255, 61, 0, 0.8)'; // Destructive
    });

    const borderColors = scores.map(score => {
        if (score >= 80) return 'rgba(0, 255, 204, 1)';
        if (score >= 50) return 'rgba(255, 230, 0, 1)';
        return 'rgba(255, 61, 0, 1)';
    });

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Match Score (%)',
                data: scores,
                backgroundColor: backgroundColors,
                borderColor: borderColors,
                borderWidth: 2,
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                },
                title: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            return 'Score: ' + context.parsed.y.toFixed(1) + '%';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function (value) {
                            return value + '%';
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
}

// Create pie chart for score distribution
function createScoreDistributionChart(excellent, good, average) {
    const ctx = document.getElementById('distributionChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Excellent (80%+)', 'Good (50-79%)', 'Average (<50%)'],
            datasets: [{
                data: [excellent, good, average],
                backgroundColor: [
                    'rgba(0, 255, 204, 0.8)', // Accent (Chart 4)
                    'rgba(255, 230, 0, 0.8)', // Chart 5 (Warning)
                    'rgba(255, 61, 0, 0.8)'    // Destructive
                ],
                borderColor: [
                    'rgba(0, 255, 204, 1)',
                    'rgba(255, 230, 0, 1)',
                    'rgba(255, 61, 0, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
}

// Refresh chart data
function refreshCharts() {
    fetch('get_report_data.php')
        .then(response => response.json())
        .then(data => {
            if (data && data.length > 0) {
                // Destroy existing chart and create new one
                const canvas = document.getElementById('scoreChart');
                const existingChart = Chart.getChart(canvas);
                if (existingChart) {
                    existingChart.destroy();
                }
                createScoreChart(data);
            }
        })
        .catch(error => {
            console.error('Error refreshing charts:', error);
        });
}
