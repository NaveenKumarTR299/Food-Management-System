// ------------------------
// Sidebar Toggle
// ------------------------
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("closed");
    document.getElementById("topbar").classList.toggle("shift");
    document.getElementById("content").classList.toggle("shift");
}


// ------------------------
// ORDERS BAR CHART
// ------------------------
if (typeof ordersData !== "undefined") {

    const ctx = document.getElementById('ordersChart').getContext('2d');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
            datasets: [{
                label: 'Orders',
                data: ordersData,
                backgroundColor: '#0984e3',
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
}
