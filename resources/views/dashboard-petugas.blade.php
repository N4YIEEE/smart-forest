<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Petugas</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #111;
    overflow: hidden;
}

/* WRAPPER */
.wrapper {
    display: flex;
    height: 100vh;
    padding: 0px;
}

/* SIDEBAR */
.sidebar {
    width: 230px;
    background: #0f0f0f;
    border-radius: 25px 0 0 25px;
    padding: 20px;
    color: white;
    position: relative;
}

.menu-item {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 10px;
}

.menu-item.active {
    background: #0a7d2c;
}

.logout-box {
    position: absolute;
    bottom: 20px;
    left: 20px;
    right: 20px;
    border: 1px solid white;
    padding: 10px;
    border-radius: 10px;
    text-align: center;
}

/* MAIN */
.main {
    flex: 1;
    background: #1a1a1a;
    border-radius: 0 25px 25px 0;
    padding: 25px;
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 25px;
}

/* LEFT */
.left {
    display: flex;
    flex-direction: column;
}

/* GRAPH */
.chart-box {
    background: #000;
    border-radius: 20px;
    padding: 15px;
    height: 250px;
}

/* HISTORY */
.history {
    background: #000;
    border-radius: 20px;
    padding: 15px;
    margin-top: 20px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.history-item {
    background: #111;
    border-radius: 12px;
    padding: 10px 15px;
    display: flex;
    justify-content: space-between;
    color: white;
    font-size: 14px;
    padding-bottom: 5px;
}

/* RIGHT */
.right {
    display: flex;
    flex-direction: column;
}

/* STATUS */
.status-box {
    background: #000;
    border-radius: 15px;
    padding: 12px;
    margin-bottom: 15px;
    color: white;
    display: flex;
    justify-content: space-between;
}

/* CONTROL */
.control {
    margin-top: 20px;
}

.control-buttons {
    display: flex;
    gap: 15px;
    margin-top: 10px;
}

.control-box {
    flex: 1;
    background: #000;
    border-radius: 20px;
    padding: 25px;
    text-align: center;
    font-size: 20px;
}

.on { color: #00ff88; }
.off { color: red; }

h3 {
    color: white;
    margin-bottom: 10px;
}

.logout-box {
    text-decoration: none;
    color: white;
}

</style>
</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <p>👤 Username</p>

        <div class="menu-item active">Dashboard</div>
        <div class="menu-item">Log Activity</div>
        <div class="menu-item">Map</div>

        <a href="/" class="logout-box">Logout</a>
    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- LEFT -->
        <div class="left">

            <h3>Grafik Suhu</h3>

            <div class="chart-box">
                <canvas id="chart"></canvas>
            </div>

            <h3 style="margin-top:15px;">Riwayat Suhu</h3>

            <div class="history">
                <div class="history-item"><span>25° Celsius</span><span>07.30</span></div>
                <div class="history-item"><span>30° Celsius</span><span>07.47</span></div>
                <div class="history-item"><span>27° Celsius</span><span>08.15</span></div>
                <div class="history-item"><span>24° Celsius</span><span>09.10</span></div>
                <div class="history-item"><span>20° Celsius</span><span>10.05</span></div>
                <div class="history-item"><span>25° Celsius</span><span>10.21</span></div>
            </div>

        </div>

        <!-- RIGHT -->
        <div class="right">

            <h3>Status Suhu</h3>

            <div class="status-box">
                <span>🟢 Aman</span>
                <span>26° Celsius - 10:05</span>
            </div>

            <div class="status-box">
                <span>🟡 Waspada</span>
                <span>36° Celsius - 12:25</span>
            </div>

            <div class="status-box">
                <span>🔴 Bahaya</span>
                <span>52° Celsius - 13:30</span>
            </div>

            <div class="control">
                <h3>Control Device</h3>

                <div class="control-buttons">
                    <div class="control-box on">ON</div>
                    <div class="control-box off">OFF</div>
                </div>
            </div>

        </div>

    </div>

</div>

<script>
new Chart(document.getElementById('chart'), {
    type: 'line',
    data: {
        labels: ['10:00','10:05','10:10','10:15','10:20','10:25'],
        datasets: [{
            label: 'Suhu',
            data: [25,28,32,34,37,40],
            borderColor: '#00ff88',
            tension: 0.4
        }]
    },
    options: {
        plugins: {
            legend: { labels: { color: 'white' } }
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