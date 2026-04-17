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
    overflow: hidden; 
    padding: 0;
    background: #6b8062;
}

/* WRAPPER */
.wrapper {
    height: 100vh;
    display: flex;
    width: 100vw;
}

/* SIDEBAR */
.sidebar {
    width: 230px;
    background: #4f6447;
    border-radius: 0px;
    padding: 20px;
    color: white;
    position: relative;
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
}

.menu-item.active {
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
}

/* MAIN */
.main {
    flex: 1;
    background: #6f8567;
    border-radius: 0 25px 25px 0;
    display: flex;
    justify-content: center;
}

/* CONTENT */
.content {
    width: 90%;
    max-width: 1100px;
    padding: 30px;
}

/* TOP GRID */
.top {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
}

/* CHART */
.chart-box {
    background: #000;
    border-radius: 30px;
    padding: 20px;
}

/* RIWAYAT */
.history-box {
    background: #ddd;
    padding: 15px;
    border-radius: 15px;
    margin-bottom: 15px;
}

/* STATUS */
.status-section {
    margin-top: 40px;
}

.status {
    display: flex;
    gap: 25px;
    margin-top: 15px;
}

.status-box {
    padding: 20px;
    border-radius: 20px;
    width: 220px;
    color: white;
    text-align: center;
    font-weight: bold;
}

/* WARNA STATUS */
.aman { background: #4CAF50; }
.waspada { background: #FFC107; color: black; }
.bahaya { background: #F44336; }

/* MINI INFO */
.summary {
    margin-bottom: 20px;
    font-size: 14px;
}

.logout-box {
    text-decoration: none;
    color: white;
}

html {
    margin: 0;
    padding: 0;
}
</style>
</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="profile-box">👤 Username</div>

        <div class="menu-item active">📊 Dashboard User</div>

        <a href="/" class="logout-box">🚪 Logout</a>
    </div>

    <!-- MAIN -->
    <div class="main">
        <div class="content">

            <!-- RINGKASAN -->
            <div class="summary">
                🔥 Suhu tertinggi: 52°C | ❄️ Terendah: 25°C | 📊 Rata-rata: 38°C
            </div>

            <!-- TOP -->
            <div class="top">

                <!-- GRAFIK -->
                <div>
                    <h2>Grafik Suhu</h2>

                    <div class="chart-box">
                        <canvas id="chart"></canvas>
                    </div>
                </div>

                <!-- RIWAYAT -->
                <div>
                    <h2>Riwayat Suhu</h2>

                    <div class="history-box">🟢 Aman - 26°C - 10:05</div>
                    <div class="history-box">🟡 Waspada - 36°C - 12:25</div>
                    <div class="history-box">🔴 Bahaya - 52°C - 13:30</div>
                </div>

            </div>

            <!-- STATUS -->
            <div class="status-section">
                <h2>Status Suhu</h2>

                <div class="status">
                    <div class="status-box aman">Aman<br>26°C</div>
                    <div class="status-box waspada">Waspada<br>36°C</div>
                    <div class="status-box bahaya">Bahaya<br>52°C</div>
                </div>
            </div>

        </div>
    </div>

</div>

<!-- CHART SCRIPT -->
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
                labels: {
                    color: 'white'
                }
            }
        },
        scales: {
            x: {
                ticks: { color: 'white' }
            },
            y: {
                ticks: { color: 'white' }
            }
        }
    }
});
</script>

</body>
</html>