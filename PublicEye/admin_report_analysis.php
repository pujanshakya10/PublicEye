<?php
session_start();
include("includes/connect.php");
include("includes/header2.php");

// 1. Admin Authorization
if (!isset($_SESSION['admin']) && !isset($_SESSION['username'])) { 
    header("Location: login.php");
    exit;
}

// 2. PHP-Based Analysis (No Python Required!)
require_once("includes/ImprovedArimaAnalysis.php");

// Fetch raw reporting data for analysis
$rawQuery = "SELECT created_at FROM reporting ORDER BY created_at ASC";
$rawResult = $conn->query($rawQuery);
$rawData = [];
while ($row = $rawResult->fetch_assoc()) {
    $rawData[] = $row;
}

// Perform Improved Analysis
$analyzer = new ImprovedArimaAnalysis();
$analyzer->aggregateDaily($rawData);
$analyzer->detectAnomalies();
$analyzer->saveToDatabase($conn);




// 3. Fetch Data for Chart

// A. Historical Data
$histQuery = "SELECT DATE(created_at) as r_date, COUNT(*) as count FROM reporting GROUP BY DATE(created_at) ORDER BY r_date ASC";
$histResult = $conn->query($histQuery);
$historicalData = [];
while ($row = $histResult->fetch_assoc()) {
    $historicalData[] = $row;
}

// B. Anomalies
$anomQuery = "SELECT report_date, report_count FROM report_anomalies ORDER BY report_date ASC";
$anomResult = $conn->query($anomQuery);
$anomalyData = [];
while ($row = $anomResult->fetch_assoc()) {
    // Map date to count for easy lookup or just store objects
    $anomalyData[$row['report_date']] = $row['report_count'];
}

// Prepare JSON for JS
$jsHistorical = json_encode($historicalData);
$jsAnomalies = json_encode($anomalyData);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Analysis Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
          --primary: #2563eb;
          --accent: #0ea5e9;
          --dark-bg: #0f172a;
          --card-bg: rgba(255, 255, 255, 0.05);
          --light-text: #f8fafc;
        }
        body {
          font-family: 'Outfit', sans-serif;
          background-color: var(--dark-bg);
          color: var(--light-text);
          margin: 0;
          padding: 30px;
        }
        .container {
          max-width: 1000px;
          margin: auto;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .chart-container {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.1);
            position: relative;
            height: 60vh;
            width: 100%;
        }
        .btn-back {
            background: rgba(255,255,255,0.1);
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
        }
        .btn-back:hover {
            background: rgba(255,255,255,0.2);
        }
        .insight-box {
            margin-top: 30px;
            background: rgba(16, 185, 129, 0.1); /* Emerald tint */
            border: 1px solid rgba(16, 185, 129, 0.2);
            padding: 20px;
            border-radius: 15px;
        }
        .insight-title {
            color: #34d399; /* Emerald 400 */
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container page-hero-bg">
    <div class="header">
        <h1>Analysis Dashboard</h1>
        <a href="admin_report_view.php" class="btn-back">Back to Reports</a>
    </div>

    <div class="chart-container">
        <canvas id="reportChart"></canvas>
    </div>

    <div class="insight-box">
        
        <p>
            The system analyzes historical report data to detect anomalies.
            The <strong>blue line</strong> shows actual reports received. 
            <br><br>
            <span style="color: #ef4444; font-weight:bold;">Red dots</span> indicate detected anomalies (unusual spikes) in your historical data where Z-score > 2.0.
        </p>
    </div>
</div>

<script>
    const historicalRaw = <?php echo $jsHistorical; ?>;
    const anomaliesMap = <?php echo $jsAnomalies; ?>;

    // Process Data for Chart.js
    // We need a unified timeline or separate datasets.
    // Let's create labels from standard dates.
    
    // sorting function
    const sortByDate = (a, b) => new Date(a) - new Date(b);

    const histDates = historicalRaw.map(d => d.r_date);
    
    // Combine all unique dates sorted
    const allDates = [...new Set([...histDates])].sort(sortByDate);

    const actualDataPoints = allDates.map(date => {
        const found = historicalRaw.find(d => d.r_date === date);
        return found ? found.count : null; // null breaks the line if missing, or 0? 
        // Better: if date is in past relative to now, 0. If data is sparse, maybe 0.
        // Assuming data is continuous enough or we want gaps. Let's use null for gaps to be safe.
    });

    // Anomalies Point Data
    // We want a point dataset that overlays the actuals
    const anomalyPoints = allDates.map((date, index) => {
        if (anomaliesMap[date] !== undefined) {
             return anomaliesMap[date]; 
        }
        return null;
    });

    const ctx = document.getElementById('reportChart').getContext('2d');
    const reportChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: allDates,
            datasets: [
                {
                    label: 'Actual Reports',
                    data: actualDataPoints,
                    borderColor: '#3b82f6', // blue-500
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true
                },
                {
                    label: 'Anomalies',
                    data: anomalyPoints,
                    backgroundColor: '#ef4444', // red-500
                    borderColor: '#ef4444',
                    borderWidth: 0,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    type: 'scatter' // Draw as points
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: { color: '#cbd5e1' }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255,255,255,0.1)' },
                    ticks: { color: '#94a3b8' }
                },
                x: {
                    grid: { color: 'rgba(255,255,255,0.1)' },
                    ticks: { color: '#94a3b8' }
                }
            }
        }
    });
</script>

</body>
</html>
