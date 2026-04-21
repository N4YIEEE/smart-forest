<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard User</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #6b8062;
}

/* WRAPPER */
.wrapper {
    display: grid;
    grid-template-columns: 230px 1fr 320px;
    height: 100vh;
}

/* SIDEBAR */
.sidebar {
    background: #4f6447;
    padding: 20px;
    color: white;
}

.profile-box {
    background: rgba(255,255,255,0.2);
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.menu-item {
    padding: 12px;
    border-radius: 10px;
    background: rgba(255,255,255,0.2);
}

.logout-box {
    position: absolute;
    bottom: 20px;
    left: 20px;
    right: 20px;
    background: rgba(255,255,255,0.2);
    padding: 12px;
    border-radius: 10px;
    text-align: center;
    color: white;
    text-decoration: none;
}

/* MAIN */
.main {
    padding: 25px;
}

/* CARD ATAS */
.cards {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
}

.card {
    flex: 1;
    background: white;
    border-radius: 15px;
    padding: 15px;
    text-align: center;
}

.card h2 {
    margin: 5px 0 0;
}

/* CHART */
.chart-box {
    background: #000;
    border-radius: 25px;
    padding: 20px;
}

/* RIGHT PANEL */
.right {
    padding: 25px;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* STATUS */
.current-status {
    background: white;
    padding: 20px;
    border-radius: 15px;
    text-align: center;
}

.current-status h1 {
    margin: 0;
    font-size: 40px;
}

.danger {
    color: #F44336;
    font-weight: bold;
}

/* RIWAYAT */
.history-box {
    background: white;
    padding: 12px;
    border-radius: 12px;
    margin-bottom: 10px;
}
</style>
</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="profile-box">👤 Username</div>
        <div class="menu-item">📊 Dashboard User</div>
        <a href="/" class="logout-box">🚪 Logout</a>
    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- CARDS -->
        <div class="cards">
            <div class="card">
                🔥
                <h2>52°C</h2>
                <p>Tertinggi</p>
            </div>
            <div class="card">
                ❄️
                <h2>25°C</h2>
                <p>Terendah</p>
            </div>
            <div class="card">
                📊
                <h2>38°C</h2>
                <p>Rata-rata</p>
            </div>
        </div>

        <!-- CHART -->
        <h2>Grafik Suhu</h2>
        <div class="chart-box">
            <canvas id="chart"></canvas>
        </div>

    </div>

    <!-- RIGHT -->
    <div class="right">

        <!-- STATUS SEKARANG -->
        <div class="current-status">
            <p>Status Saat Ini</p>
            <h1 class="danger">52°C</h1>
            <p>🔥 Bahaya</p>
        </div>

        <!-- RIWAYAT -->
        <div>
            <h3>Riwayat Suhu</h3>
            <div class="history-box">🟢 Aman - 26°C - 10:05</div>
            <div class="history-box">🟡 Waspada - 36°C - 12:25</div>
            <div class="history-box">🔴 Bahaya - 52°C - 13:30</div>
        </div>

    </div>

</div>

<script>
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['10:00','10:05','10:10','10:15','10:20','10:25','10:30','10:35','10:40','10:45','10:50','10:55'],
        datasets: [{
            label: 'Suhu (°C)',
            data: [25, 28, 32, 34, 37, 40, 42, 44, 46, 48, 49, 52],
            borderColor: '#00ff88',
            backgroundColor: 'rgba(0,255,136,0.2)',
            tension: 0.4
        }]
    },
    options: {
        plugins: {
            legend: {
                labels: { color: 'white' }
            }
        },
        scales: {
            x: { ticks: { color: 'white' } },
            y: { ticks: { color: 'white' } }
        }
    }
});
</script>

</body>
</html>