<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard User</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* RESET */
* {
    box-sizing: border-box;
}

html, body {
    margin: 0;
    padding: 0;
    height: 100%;
    overflow: hidden; /* penting biar ga scroll */
    font-family: 'Poppins', sans-serif;
    background: #6f8468;
}

/* WRAPPER */
.wrapper {
    display: grid;
    grid-template-columns: 220px 1fr 320px;
    width: 100vw;
    height: 100vh;
    overflow: hidden;
}

/* SIDEBAR */
.sidebar {
    background: #4e6447;
    color: white;
    padding: 20px;
    display: flex;
    flex-direction: column;
    border-right: 1px solid rgba(255,255,255,0.1);
}

.profile {
    padding: 12px;
    background: rgba(255,255,255,0.2);
    border-radius: 10px;
    margin-bottom: 20px;
}

.menu {
    padding: 12px;
    background: rgba(255,255,255,0.2);
    border-radius: 10px;
}

.logout {
    margin-top: auto;
    background: rgba(255,255,255,0.2);
    padding: 12px;
    border-radius: 10px;
    text-align: center;
}

/* MAIN */
.main {
    padding: 20px;
    overflow: hidden;
}

/* TITLE */
h2 {
    color: #f1f1f1;
    margin: 0 0 10px 0;
    font-size: 20px;
}

/* CHART */
.chart-box {
    background: #000;
    border-radius: 25px;
    padding: 15px;
    height: 320px; /* penting biar ga kepanjangan */
    box-shadow: 0 0 25px rgba(0,255,150,0.2);
}

/* RIGHT PANEL */
.right {
    padding: 20px;
    overflow: hidden;
}

/* RIWAYAT */
.history-card {
    background: #dcdcdc;
    padding: 12px;
    border-radius: 12px;
    margin-bottom: 12px;
    display: flex;
    justify-content: space-between;
    font-size: 14px;
}

/* STATUS */
.status-section {
    margin-top: 25px;
}

.status-container {
    display: flex;
    gap: 15px;
}

.status-card {
    background: #dcdcdc;
    padding: 15px;
    border-radius: 15px;
    flex: 1;
    text-align: center;
    font-size: 14px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* WARNA STATUS */
.green { color: #2ecc71; }
.yellow { color: #f1c40f; }
.red { color: #e74c3c; }

</style>
</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="profile">👤 Username</div>
        <div class="menu">📊 Dashboard User</div>
        <div class="logout">🚪 Logout</div>
    </div>

    <!-- MAIN -->
    <div class="main">

        <h2>Grafik Suhu</h2>

        <div class="chart-box">
            <canvas id="chart"></canvas>
        </div>

        <!-- STATUS -->
        <div class="status-section">
            <h2>Status Suhu</h2>

            <div class="status-container">
                <div class="status-card">
                    <div class="green">🌡 Aman</div>
                    <p>26°C - 10:05</p>
                </div>

                <div class="status-card">
                    <div class="yellow">🌡 Waspada</div>
                    <p>36°C - 12:25</p>
                </div>

                <div class="status-card">
                    <div class="red">🌡 Bahaya</div>
                    <p>52°C - 13:30</p>
                </div>
            </div>
        </div>

    </div>

    <!-- RIGHT -->
    <div class="right">
        <h2>Riwayat Suhu</h2>

        <div class="history-card">
            <span class="green">🌡 Aman</span>
            <span>26°C - 10:05</span>
        </div>

        <div class="history-card">
            <span class="yellow">🌡 Waspada</span>
            <span>36°C - 12:25</span>
        </div>

        <div class="history-card">
            <span class="red">🌡 Bahaya</span>
            <span>52°C - 13:30</span>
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
            tension: 0.4,
            pointBackgroundColor: '#00ff88'
        }]
    },
    options: {
        plugins: {
            legend: {
                labels: { color: '#00ff88' }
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