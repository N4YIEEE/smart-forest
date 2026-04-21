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
    overflow: hidden;
    font-family: 'Poppins', sans-serif;
    background: #6f8468;
}

/* WRAPPER */
.wrapper {
    display: grid;
    grid-template-columns: 220px 1fr;
    width: 100vw;
    height: 100vh;
}

/* SIDEBAR */
.sidebar {
    background: linear-gradient(180deg, #4e6447, #3f5239);
    color: white;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.profile {
    padding: 14px;
    border-radius: 14px;
    background: transparent;
    display: flex;
    align-items: center;
    gap: 15px;
    margin-top: 45px; 
    margin-bottom: -10px;
}

.profile img {
    width: 18px;
}

.menu {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 15px;

    padding: 10px 5px;
    background: transparent;
    border-radius: 0;

    transition: 0.3s;
}

.menu img {
    width: 18px;
}

.menu.active {
    padding: 14px;
    border-radius: 14px;

    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(10px);
}

.menu.flat {
    opacity: 0.85;
}

.menu.flat:hover {
    opacity: 1;
    transform: translateX(5px);
}

.logout {
    margin-top: auto;
    padding: 14px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: rgba(255,255,255,0.08);
    text-decoration: none;
    color: white;
}

.logout img {
    width: 16px;
}

/* MAIN */
.main {
    padding: 20px 30px;
}

/* TITLE */
h2 {
    color: #f1f1f1;
    margin: 10px 0;
}

/* STATUS */
.status-container {
    display: flex;
    gap: 15px;
}

.status-card {
    background: #e9e9e9;
    padding: 16px;
    border-radius: 16px;
    flex: 1;
    text-align: center;
    font-weight: 500;
}

/* CHART */
.chart-box {
    background: #000;
    border-radius: 25px;
    padding: 15px;
    height: 320px;
    margin-top: 10px;
    margin-bottom: 20px; /* penting biar ga nempel */
}

/* RIWAYAT */
.history-section {
    margin-top: 10px;
}

.history-card {
    display: flex;
    justify-content: space-between;
    align-items: center;

    background: #f2f2f2;
    padding: 14px 18px;
    border-radius: 14px;
    margin-bottom: 12px;

    box-shadow: 0 3px 8px rgba(0,0,0,0.08);
    transition: 0.2s;
}

.history-card:hover {
    transform: translateX(4px);
}

/* kiri */
.history-card .left {
    font-weight: 500;
}

/* kanan */
.history-card .right {
    text-align: right;
}

.history-card .right strong {
    font-size: 15px;
}

.history-card .right small {
    font-size: 12px;
    color: #777;
}

/* WARNA */
.green { color: #2ecc71; }
.yellow { color: #f1c40f; }
.red { color: #e74c3c; }

</style>
</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="profile">
            <img src="/icon/user.png">
            <span>Username</span>
        </div>

        <div class="menu active">
            <img src="/icon/dashboard.png">
            <span>Dashboard User</span>
        </div>

        <div class="menu flat">
            <img src="icon/grafik.png">
            <span>Grafik Suhu</span>
        </div>

        <div class="menu flat">
            <img src="icon/riwayat.png">
            <span>Riwayat Suhu</span>
        </div>

        <a href="/" class="logout">
            <img src="/icon/logout.png">
            <span>Logout</span>
        </a>
    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- STATUS -->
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

        <!-- CHART -->
        <div class="chart-box">
            <canvas id="chart"></canvas>
        </div>

        <!-- RIWAYAT -->
        <div class="history-section">

            <div class="history-card">
                <div class="left green">🌡 Aman</div>
                <div class="right">
                    <strong>26°C</strong>
                    <small>Senin, 21 Apr 2026 • 10:05</small>
                </div>
            </div>

            <div class="history-card">
                <div class="left yellow">🌡 Waspada</div>
                <div class="right">
                    <strong>36°C</strong>
                    <small>Senin, 21 Apr 2026 • 12:25</small>
                </div>
            </div>

            <div class="history-card">
                <div class="left red">🌡 Bahaya</div>
                <div class="right">
                    <strong>52°C</strong>
                    <small>Senin, 21 Apr 2026 • 13:30</small>
                </div>
            </div>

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