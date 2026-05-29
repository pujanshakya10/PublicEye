<?php
// Quick test script for the forecasting system
require_once("includes/connect.php");
require_once("includes/ImprovedArimaAnalysis.php");

echo "<h1>Forecasting Algorithm Test</h1>";
echo "<pre>";

// Fetch data
$rawQuery = "SELECT created_at FROM reporting ORDER BY created_at ASC";
$rawResult = $conn->query($rawQuery);
$rawData = [];
while ($row = $rawResult->fetch_assoc()) {
    $rawData[] = $row;
}

echo "========================================\n";
echo "Historical Data: " . count($rawData) . " total reports\n";
echo "========================================\n\n";

// Run analysis
$analyzer = new ImprovedArimaAnalysis();
$analyzer->aggregateDaily($rawData);
$analyzer->forecastMultipleDays();
$analyzer->detectAnomalies();

// Get results
$dailyCounts = $analyzer->getDailyCounts();
$forecasts = $analyzer->getForecasts();
$anomalies = $analyzer->getAnomalies();

// Display daily counts
echo "DAILY COUNTS (Last 10 days):\n";
echo "----------------------------\n";
$lastTen = array_slice($dailyCounts, -10, 10, true);
foreach ($lastTen as $date => $count) {
    echo "$date: $count reports\n";
}

// Display forecasts
echo "\n\n7-DAY FORECAST:\n";
echo "----------------------------\n";
foreach ($forecasts as $forecast) {
    echo $forecast['date'] . ": " . $forecast['prediction'] . " reports (predicted)\n";
}

// Display anomalies
echo "\n\nANOMALIES DETECTED:\n";
echo "----------------------------\n";
if (empty($anomalies)) {
    echo "No anomalies detected (data is consistent)\n";
} else {
    foreach ($anomalies as $date => $data) {
        echo "$date: {$data['count']} reports (Z-score: " . round($data['z_score'], 2) . ")\n";
    }
}

echo "\n\n========================================\n";
echo "Saving to database...\n";
$analyzer->saveToDatabase($conn);
echo "✓ DONE! Data saved to report_forecast and report_anomalies tables\n";
echo "========================================\n";

echo "</pre>";

// Show verification query
echo "<h2>Database Verification</h2>";
echo "<h3>Forecasts in Database:</h3>";
$result = $conn->query("SELECT * FROM report_forecast ORDER BY forecast_date ASC");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Date</th><th>Predicted Reports</th><th>Created At</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr><td>{$row['forecast_date']}</td><td>{$row['predicted_reports']}</td><td>{$row['created_at']}</td></tr>";
}
echo "</table>";

echo "<h3>Anomalies in Database:</h3>";
$result = $conn->query("SELECT * FROM report_anomalies ORDER BY report_date ASC");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Date</th><th>Report Count</th><th>Z-Score</th><th>Detected At</th></tr>";
if ($result->num_rows == 0) {
    echo "<tr><td colspan='4'>No anomalies detected</td></tr>";
} else {
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['report_date']}</td><td>{$row['report_count']}</td><td>" . round($row['z_score'], 2) . "</td><td>{$row['detected_at']}</td></tr>";
    }
}
echo "</table>";

echo "<hr>";
echo "<p><a href='admin_report_analysis.php'>View Full Analysis Dashboard →</a></p>";
?>
