// Initialize Lucide Icons
lucide.createIcons();

// Mobile Menu Toggle
const mobileMenuBtn = document.getElementById('mobile-menu-btn');
const sidebar = document.getElementById('sidebar');

mobileMenuBtn.addEventListener('click', () => {
    const isClosed = sidebar.classList.contains('-translate-x-full');
    if (isClosed) {
        sidebar.classList.remove('-translate-x-full');
    } else {
        sidebar.classList.add('-translate-x-full');
    }
});

// Sales Chart Configuration (Replicating SalesChart.tsx)
const ctx = document.getElementById('salesChart').getContext('2d');

// Gradient similar to the Recharts definition
const gradient = ctx.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, 'rgba(240, 84, 18, 0.3)'); // hsl(16, 90%, 55%) approx
gradient.addColorStop(1, 'rgba(240, 84, 18, 0)');

const salesData = {
    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
    datasets: [{
        label: 'Sales',
        data: [24000, 35000, 28000, 42000, 55000, 48000, 32000],
        borderColor: 'hsl(16, 90%, 55%)',
        backgroundColor: gradient,
        borderWidth: 2,
        tension: 0.4, // Smooth curve (monotone)
        fill: true,
        pointRadius: 0,
        pointHoverRadius: 4
    }]
};

const chartConfig = {
    type: 'line',
    data: salesData,
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: '#ffffff',
                titleColor: '#1e293b',
                bodyColor: '#1e293b',
                borderColor: '#e2e8f0',
                borderWidth: 1,
                padding: 10,
                displayColors: false,
                callbacks: {
                    label: function(context) {
                        return '₱' + context.parsed.y.toLocaleString();
                    }
                }
            }
        },
        scales: {
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#64748b', // muted-foreground
                    font: {
                        size: 12
                    }
                },
                border: {
                    display: false
                }
            },
            y: {
                grid: {
                    color: '#e2e8f0', // border color
                    borderDash: [5, 5]
                },
                ticks: {
                    color: '#64748b',
                    font: {
                        size: 12
                    },
                    callback: function(value) {
                        return '₱' + (value / 1000).toFixed(0) + 'k';
                    }
                },
                border: {
                    display: false
                }
            }
        },
        interaction: {
            intersect: false,
            mode: 'index',
        },
    }
};

new Chart(ctx, chartConfig);