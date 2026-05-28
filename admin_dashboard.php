
<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { 
    header("Location: admin_login.php"); 
    exit(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title> Admin Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { margin: 0; min-height: 100vh; display: flex; flex-direction: column; align-items: center; background: #0b0b0b; font-family: 'Poppins', sans-serif; color: white; padding: 20px; }
        #bgVideo { position: fixed; right: 0; bottom: 0; min-width: 100%; min-height: 100%; z-index: -1; object-fit: cover; filter: brightness(0.3); }
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px; width: 90%; max-width: 1200px; margin-top: 50px; }
        .chart-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(20px); border-radius: 25px; border: 1px solid rgba(255, 255, 255, 0.1); padding: 30px; text-align: center; }
        .nav-btn { display: inline-block; margin-bottom: 20px; padding: 10px 25px; background: #d81b60; color: white; text-decoration: none; border-radius: 50px; font-weight: bold; }
        .logout-btn { margin-top: 40px; padding: 10px 30px; background: rgba(255, 50, 50, 0.2); border: 1px solid #ff3232; color: #ff3232; border-radius: 50px; text-decoration: none; }
    </style>
</head>
<body>
    <video autoplay muted loop playsinline id="bgVideo">
        <source src="bg5_video.mp4" type="video/mp4">
    </video>
    <h1>ADMIN DASHBOARD</h1>
    
   <a href="view_orders.php" class="nav-btn">📦 VIEW ALL ORDERS</a>

<a href="admin_report.php" class="nav-btn" style="background: #1e88e5; margin-left: 10px;">📊 VIEW DAILY REPORT</a>
<a href="admin_add_book.php" class="nav-btn" style="background: #4caf50; margin-left: 10px;">➕ ADD NEW BOOK</a>

    <div class="dashboard-grid">
        <div class="chart-card"><h2>BOOK CATEGORIES</h2><canvas id="inventoryChart"></canvas></div>
        <div class="chart-card"><h2>SALES & ORDERS</h2><canvas id="salesChart"></canvas></div>
    </div>
    <a href="admin_login.php" class="logout-btn">Logout & Exit System</a>

    <script>
        
        let inventoryChart, salesChart;
        function initCharts() {
            const ctx1 = document.getElementById('inventoryChart').getContext('2d');
            inventoryChart = new Chart(ctx1, { type: 'doughnut', data: { labels: [], datasets: [{ data: [], backgroundColor: ['#d81b60', '#1e88e5', '#ffc107', '#4caf50'], borderWidth: 0 }] }, options: { plugins: { legend: { labels: { color: '#fff' } } } } });
            const ctx2 = document.getElementById('salesChart').getContext('2d');
            salesChart = new Chart(ctx2, { type: 'bar', data: { labels: ['Total Orders', 'Books Sold'], datasets: [{ label: 'Real-time Stats', data: [0, 0], backgroundColor: ['#36a2eb', '#ff6384'], borderRadius: 10 }] }, options: { scales: { y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.1)' }, ticks: { color: '#fff' } }, x: { ticks: { color: '#fff' } } }, plugins: { legend: { display: false } } } });
        }
        async function updateDashboard() {
            try {
                const response = await fetch('get_chart_data.php');
                const data = await response.json();
                inventoryChart.data.labels = data.inventory.map(i => i.label);
                inventoryChart.data.datasets[0].data = data.inventory.map(i => i.value);
                inventoryChart.update();
                salesChart.data.datasets[0].data = [data.stats.orders, data.stats.sales];
                salesChart.update();
            } catch (e) { console.error("Update failed", e); }
        }
        window.onload = () => { initCharts(); updateDashboard(); setInterval(updateDashboard, 3000); };
    </script>
</body>
</html>