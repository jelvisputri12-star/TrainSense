<?php
require_once __DIR__ . "/../includes/auth.php";

requireLogin();

$user = currentUser();

date_default_timezone_set("Asia/Jakarta");

$userName = trim((string) ($user["name"] ?? "Pengguna"));
$firstName = explode(" ", $userName)[0] ?: "Pengguna";
$roleName = ucfirst((string) ($user["role"] ?? "user"));
$currentDate = date("d F Y");
$currentHour = (int) date("G");

if ($currentHour >= 4 && $currentHour < 11) {
    $greeting = "Selamat pagi";
} elseif ($currentHour >= 11 && $currentHour < 15) {
    $greeting = "Selamat siang";
} elseif ($currentHour >= 15 && $currentHour < 18) {
    $greeting = "Selamat sore";
} else {
    $greeting = "Selamat malam";
}

function dashboardEscape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

// Seluruh angka di bawah merupakan data simulasi untuk portofolio.
$stationSummary = [
    ["name" => "Station A", "code" => "STA-01", "passengers" => "2.840", "density" => 35, "status" => "Normal", "class" => "normal"],
    ["name" => "Station B", "code" => "STB-02", "passengers" => "3.620", "density" => 65, "status" => "Moderate", "class" => "moderate"],
    ["name" => "Station C", "code" => "STC-03", "passengers" => "2.120", "density" => 42, "status" => "Normal", "class" => "normal"],
    ["name" => "Station D", "code" => "STD-04", "passengers" => "3.900", "density" => 88, "status" => "High", "class" => "high"],
];

$quickInsights = [
    ["icon" => "◷", "title" => "Peak period", "value" => "07:00–09:00", "description" => "Ilustrasi periode dengan aktivitas tertinggi"],
    ["icon" => "⌖", "title" => "Busiest station", "value" => "Station D", "description" => "3.900 penumpang pada data simulasi"],
    ["icon" => "◉", "title" => "Crowd overview", "value" => "Moderate", "description" => "Ringkasan indikator kepadatan simulasi"],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | TrainSense</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="dashboard-body">
<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="dashboard-sidebar">
        <a href="index.php" class="dashboard-brand">
            <div class="dashboard-brand-icon">T</div>
            <div>
                <div class="dashboard-brand-name">TrainSense</div>
                <div class="dashboard-brand-subtitle">Passenger Flow Analytics</div>
            </div>
        </a>

        <div class="sidebar-label">WORKSPACE</div>
        <nav class="sidebar-nav">
            <a href="index.php" class="sidebar-link active"><span class="sidebar-icon">▦</span><span>Dashboard</span></a>
            <a href="stations.php" class="sidebar-link"><span class="sidebar-icon">⌖</span><span>Stations</span></a>
            <a href="passenger-data.php" class="sidebar-link"><span class="sidebar-icon">♙</span><span>Passenger Data</span></a>
            <a href="analytics.php" class="sidebar-link"><span class="sidebar-icon">▥</span><span>Analytics</span></a>
            <a href="crowd-monitoring.php" class="sidebar-link"><span class="sidebar-icon">◉</span><span>Crowd Monitoring</span></a>
            <a href="prediction.php" class="sidebar-link"><span class="sidebar-icon">⌁</span><span>Prediction</span></a>
            <a href="reports.php" class="sidebar-link"><span class="sidebar-icon">▤</span><span>Reports</span></a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-help-card">
                <span class="sidebar-help-icon">✦</span>
                <strong>Transit insights</strong>
                <small>Explore passenger patterns with TrainSense.</small>
            </div>

            <div class="sidebar-profile">
                <div class="profile-avatar"><?php echo strtoupper(substr($firstName, 0, 1)); ?></div>
                <div class="profile-info">
                    <strong><?php echo dashboardEscape($userName); ?></strong>
                    <span><?php echo dashboardEscape($roleName); ?> account</span>
                </div>
            </div>
            <a href="../logout.php" class="sidebar-logout"><span>↪</span> Logout</a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="dashboard-main">
        <header class="dashboard-topbar">
            <div class="topbar-title-group">
                <span class="topbar-label">TrainSense WORKSPACE / OVERVIEW</span>
                <h2>Dashboard</h2>
            </div>
            <div class="topbar-actions">
                <div class="dashboard-date-pill"><span>▦</span><?php echo dashboardEscape($currentDate); ?></div>
                <div class="topbar-user">
                    <div class="topbar-avatar"><?php echo strtoupper(substr($firstName, 0, 1)); ?></div>
                    <div>
                        <strong><?php echo dashboardEscape($firstName); ?></strong>
                        <span>Signed in</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- WELCOME BANNER -->
        <section class="dashboard-welcome">
            <div class="welcome-copy">
                <span class="welcome-label">PASSENGER FLOW ANALYTICS</span>
                <h1><?php echo dashboardEscape($greeting); ?>, <?php echo dashboardEscape($firstName); ?> <span class="welcome-wave">✦</span></h1>
                <p>Pantau aktivitas stasiun, pahami pola penumpang, dan temukan insight perjalanan dalam satu dashboard.</p>
                <div class="welcome-meta"><span class="welcome-live-dot"></span> Prototype monitoring overview <span class="welcome-meta-divider">•</span> Data simulasi</div>
            </div>
            <div class="welcome-route" aria-label="Ilustrasi jalur stasiun">
                <div class="route-caption">STATION NETWORK</div>
                <div class="route-line-wrap">
                    <span class="route-station route-station-start"></span>
                    <span class="route-track"></span>
                    <span class="route-station"></span>
                    <span class="route-track"></span>
                    <span class="route-station"></span>
                </div>
                <div class="route-station-labels"><span>North</span><span>Central</span><span>South</span></div>
                <div class="route-footer"><span>●</span> Sample network visualization</div>
            </div>
            <div class="welcome-orbit welcome-orbit-one"></div>
            <div class="welcome-orbit welcome-orbit-two"></div>
        </section>

        <!-- SAMPLE DATA NOTICE -->
        <div class="dashboard-notice">
            <span class="notice-icon">ⓘ</span>
            <p><strong>Demo environment.</strong> Semua jumlah penumpang, stasiun, dan indikator kepadatan pada halaman ini adalah data simulasi, bukan data operasional layanan kereta di Jakarta.</p>
        </div>

        <!-- SECTION HEADER -->
        <div class="dashboard-section-heading">
            <div>
                <h3>Today's overview</h3>
                <p>Ringkasan indikator utama pada data contoh TrainSense.</p>
            </div>
            <span class="overview-period"><span>◷</span> Sample daily overview</span>
        </div>

        <!-- STATISTICS -->
        <section class="dashboard-stat-grid">
            <article class="dashboard-stat-card stat-passengers">
                <div class="stat-card-top"><span class="stat-title">Total Passengers</span><span class="stat-icon green">♙</span></div>
                <div class="stat-value-row"><h3>12,480</h3><span class="stat-trend positive">↗ 8.4%</span></div>
                <div class="stat-caption">Sample daily passenger count</div>
                <div class="stat-mini-track"><span style="width:74%"></span></div>
            </article>

            <article class="dashboard-stat-card stat-stations">
                <div class="stat-card-top"><span class="stat-title">Stations Monitored</span><span class="stat-icon navy">⌖</span></div>
                <div class="stat-value-row"><h3>13</h3><span class="stat-trend neutral">Network</span></div>
                <div class="stat-caption">Sample station network</div>
                <div class="stat-mini-track navy-track"><span style="width:86%"></span></div>
            </article>

            <article class="dashboard-stat-card stat-peak">
                <div class="stat-card-top"><span class="stat-title">Peak Hour</span><span class="stat-icon yellow">◷</span></div>
                <div class="stat-value-row"><h3>08:00</h3><span class="stat-trend warning">Morning</span></div>
                <div class="stat-caption">Illustrative peak period</div>
                <div class="stat-mini-track yellow-track"><span style="width:62%"></span></div>
            </article>

            <article class="dashboard-stat-card stat-crowd">
                <div class="stat-card-top"><span class="stat-title">Crowd Status</span><span class="stat-icon red">◉</span></div>
                <div class="stat-value-row"><h3 class="status-text">Moderate</h3><span class="stat-trend warning">Monitor</span></div>
                <div class="stat-caption">Illustrative monitoring status</div>
                <div class="stat-mini-track red-track"><span style="width:65%"></span></div>
            </article>
        </section>

        <!-- CHART + CROWD -->
        <section class="dashboard-content-grid">
            <article class="dashboard-card chart-card">
                <div class="dashboard-card-header">
                    <div>
                        <div class="card-eyebrow">PASSENGER ACTIVITY</div>
                        <h3>Passenger Flow</h3>
                        <p>Distribusi penumpang berdasarkan jam pada data simulasi.</p>
                    </div>
                    <div class="chart-header-side"><span class="chart-badge">SAMPLE DATA</span><span class="chart-total">12,480 <small>passengers</small></span></div>
                </div>
                <div class="chart-legend"><span class="legend-dot"></span> Passenger volume <span class="legend-unit">Unit: passengers / hour</span></div>
                <div class="chart-container"><canvas id="passengerChart"></canvas></div>
                <div class="chart-footnote"><span>✦</span> Puncak ilustrasi aktivitas terlihat pada pukul 08:00.</div>
            </article>

            <article class="dashboard-card crowd-card">
                <div class="dashboard-card-header">
                    <div>
                        <div class="card-eyebrow">STATION CONDITION</div>
                        <h3>Simulated Passenger Flow Indicators</h3>
                        <p>Ilustrasi rasio arus terhadap kapasitas, bukan okupansi aktual.</p>
                    </div>
                    <span class="card-more-label">4 stations</span>
                </div>

                <?php foreach ($stationSummary as $station): ?>
                    <div class="crowd-item">
                        <div class="crowd-item-header">
                            <div class="crowd-station-name"><strong><?php echo dashboardEscape($station["name"]); ?></strong><small><?php echo dashboardEscape($station["code"]); ?></small></div>
                            <span class="crowd-badge <?php echo dashboardEscape($station["class"]); ?>"><?php echo dashboardEscape($station["status"]); ?></span>
                        </div>
                        <div class="crowd-progress"><div class="crowd-progress-fill <?php echo dashboardEscape($station["class"]); ?>-fill" style="width: <?php echo (int) $station["density"]; ?>%"></div></div>
                        <div class="crowd-caption"><span>Reference flow ratio</span><strong><?php echo (int) $station["density"]; ?>%</strong></div>
                    </div>
                <?php endforeach; ?>
                <div class="crowd-card-footer"><span>●</span> Indikator demo; tidak mengukur kepadatan aktual</div>
            </article>
        </section>

        <!-- LOWER DASHBOARD ROW -->
        <section class="dashboard-bottom-grid">
            <article class="dashboard-card station-summary-card">
                <div class="dashboard-card-header">
                    <div>
                        <div class="card-eyebrow">NETWORK SNAPSHOT</div>
                        <h3>Station Summary</h3>
                        <p>Perbandingan volume penumpang contoh pada beberapa stasiun.</p>
                    </div>
                    <span class="chart-badge">DEMO</span>
                </div>
                <div class="station-table-wrap">
                    <table class="station-table">
                        <thead><tr><th>Station</th><th>Passengers</th><th>Density</th><th>Status</th></tr></thead>
                        <tbody>
                        <?php foreach ($stationSummary as $station): ?>
                            <tr>
                                <td><div class="table-station"><span class="table-station-icon">⌖</span><span><strong><?php echo dashboardEscape($station["name"]); ?></strong><small><?php echo dashboardEscape($station["code"]); ?></small></span></div></td>
                                <td><strong><?php echo dashboardEscape($station["passengers"]); ?></strong></td>
                                <td><?php echo (int) $station["density"]; ?>%</td>
                                <td><span class="crowd-badge <?php echo dashboardEscape($station["class"]); ?>"><?php echo dashboardEscape($station["status"]); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </article>

            <article class="dashboard-card insights-card">
                <div class="dashboard-card-header">
                    <div>
                        <div class="card-eyebrow">QUICK INSIGHTS</div>
                        <h3>What to notice</h3>
                        <p>Ringkasan singkat dari data contoh.</p>
                    </div>
                    <span class="insight-sparkle">✦</span>
                </div>
                <div class="insight-list">
                    <?php foreach ($quickInsights as $insight): ?>
                        <div class="insight-item">
                            <span class="insight-icon"><?php echo dashboardEscape($insight["icon"]); ?></span>
                            <div><small><?php echo dashboardEscape($insight["title"]); ?></small><strong><?php echo dashboardEscape($insight["value"]); ?></strong><p><?php echo dashboardEscape($insight["description"]); ?></p></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>
        </section>

        <footer class="dashboard-footer">
            <span>TrainSense © <?php echo date("Y"); ?></span>
            <span>Independent passenger analytics prototype · Sample data</span>
        </footer>
    </main>
</div>

<script>
const chartCanvas = document.getElementById("passengerChart");

new Chart(chartCanvas, {
    type: "line",
    data: {
        labels: ["06:00", "07:00", "08:00", "09:00", "10:00", "11:00", "12:00", "13:00"],
        datasets: [{
            label: "Passengers",
            data: [420, 980, 1850, 1600, 1200, 1450, 1750, 1300],
            borderColor: "#008C65",
            backgroundColor: "rgba(0, 140, 101, 0.10)",
            fill: true,
            tension: 0.38,
            pointRadius: 3,
            pointHoverRadius: 5,
            pointBackgroundColor: "#008C65",
            pointBorderColor: "#FFFFFF",
            pointBorderWidth: 2,
            borderWidth: 2.5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { intersect: false, mode: "index" },
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: "#0B2545",
                padding: 11,
                displayColors: false,
                callbacks: {
                    label: context => context.parsed.y.toLocaleString("id-ID") + " passengers"
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                suggestedMax: 2000,
                grid: { color: "#EDF2F5", drawBorder: false },
                ticks: { color: "#8795A5", font: { size: 10 }, padding: 8 }
            },
            x: {
                grid: { display: false },
                ticks: { color: "#8795A5", font: { size: 10 }, padding: 8 }
            }
        }
    }
});
</script>
</body>
</html>
