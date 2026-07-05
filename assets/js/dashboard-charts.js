document.addEventListener("DOMContentLoaded", function () {
    fetch("/ACESIS/api/dashboard-stats.php")
        .then(response => response.json())
        .then(data => {
            createChart("categoryChart", data.categories, "bar");
            createChart("riskChart", data.risk_levels, "doughnut");
            createChart("statusChart", data.statuses, "pie");
            createChart("wardChart", data.wards, "bar");
        });
});

function createChart(id, data, type) {
    const ctx = document.getElementById(id);

    new Chart(ctx, {
        type: type,
        data: {
            labels: data.map(item => item.label),
            datasets: [{
                label: "Total",
                data: data.map(item => item.total),
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: type === "bar" ? {
                y: {
                    beginAtZero: true
                }
            } : {}
        }
    });
}