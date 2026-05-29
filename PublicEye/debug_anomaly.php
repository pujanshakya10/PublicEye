<?php
// Debug script for anomaly detection
require_once("includes/connect.php");
require_once("includes/ImprovedArimaAnalysis.php");

echo "<h1>🔍 Anomaly Detection Debug</h1>";
echo "<style>
    body { font-family: Arial; background: #1e293b; color: #f8fafc; padding: 20px; }
    .debug-box { background: rgba(255,255,255,0.05); padding: 15px; margin: 10px 0; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); }
    .warning { background: rgba(239, 68, 68, 0.1); border-color: #ef4444; }
    .success { background: rgba(16, 185, 129, 0.1); border-color: #10b981; }
    table { border-collapse: collapse; width: 100%; margin: 10px 0; }
    th, td { padding: 8px; text-align: left; border: 1px solid rgba(255,255,255,0.2); }
    th { background: rgba(37, 99, 235, 0.2); }
    .anomaly-row { background: rgba(239, 68, 68, 0.2); font-weight: bold; }
</style>";

// Fetch data
$rawQuery = "SELECT created_at FROM reporting ORDER BY created_at ASC";
$rawResult = $conn->query($rawQuery);
$rawData = [];
while ($row = $rawResult->fetch_assoc()) {
    $rawData[] = $row;
}

echo "<div class='debug-box'>";
echo "<h2>Step 1: Raw Data</h2>";
echo "<p><strong>Total Reports:</strong> " . count($rawData) . "</p>";

if (count($rawData) == 0) {
    echo "<div class='debug-box warning'>";
    echo "<h3>⚠️ NO DATA FOUND!</h3>";
    echo "<p>The 'reporting' table is empty. Add some reports first to test anomaly detection.</p>";
    echo "</div>";
    exit;
}
echo "</div>";

// Aggregate daily
$analyzer = new ImprovedArimaAnalysis();
$analyzer->aggregateDaily($rawData);
$dailyCounts = $analyzer->getDailyCounts();

echo "<div class='debug-box'>";
echo "<h2>Step 2: Daily Aggregation</h2>";
echo "<p><strong>Unique Days:</strong> " . count($dailyCounts) . "</p>";

if (count($dailyCounts) < 3) {
    echo "<div class='debug-box warning'>";
    echo "<h3>⚠️ INSUFFICIENT DATA!</h3>";
    echo "<p>Need at least 3 different days of data for anomaly detection. You only have " . count($dailyCounts) . " day(s).</p>";
    echo "</div>";
    exit;
}

echo "<table>";
echo "<tr><th>Date</th><th>Count</th></tr>";
foreach ($dailyCounts as $date => $count) {
    echo "<tr><td>$date</td><td>$count</td></tr>";
}
echo "</table>";
echo "</div>";

// Calculate statistics manually
$values = array_values($dailyCounts);
$count = count($values);
$mean = array_sum($values) / $count;

$varianceSum = 0;
foreach ($values as $val) {
    $varianceSum += pow(($val - $mean), 2);
}
$stdDev = sqrt($varianceSum / ($count - 1)); // Sample std dev

echo "<div class='debug-box success'>";
echo "<h2>Step 3: Statistical Analysis</h2>";
echo "<p><strong>Mean (μ):</strong> " . round($mean, 2) . " reports/day</p>";
echo "<p><strong>Standard Deviation (σ):</strong> " . round($stdDev, 3) . " reports</p>";

if ($stdDev < 0.001) {
    echo "<div class='debug-box warning'>";
    echo "<h3>⚠️ NO VARIANCE IN DATA!</h3>";
    echo "<p>All your daily counts are the same or very similar (σ ≈ 0). Anomaly detection requires some variation in the data.</p>";
    echo "<p><strong>Your counts:</strong> [" . implode(', ', $values) . "]</p>";
    echo "</div>";
    exit;
}

// Test different thresholds
$thresholds = [2.5, 2.0, 1.5, 1.0, 0.5, 0.1];

foreach ($thresholds as $threshold) {
    echo "<div class='debug-box'>";
    echo "<h3>Testing Z-Threshold: $threshold</h3>";
    
    $upperLimit = $mean + ($threshold * $stdDev);
    $lowerLimit = $mean - ($threshold * $stdDev);
    
    echo "<p><strong>Anomaly if:</strong> Count > " . round($upperLimit, 2) . " OR Count < " . round($lowerLimit, 2) . "</p>";
    
    $anomalyCount = 0;
    echo "<table>";
    echo "<tr><th>Date</th><th>Count</th><th>Z-Score</th><th>Status</th></tr>";
    
    $dates = array_keys($dailyCounts);
    foreach ($values as $index => $val) {
        $zScore = ($val - $mean) / $stdDev;
        $isAnomaly = abs($zScore) > $threshold;
        
        $rowClass = $isAnomaly ? 'anomaly-row' : '';
        $status = $isAnomaly ? '🚨 ANOMALY' : '✓ Normal';
        
        if ($isAnomaly) $anomalyCount++;
        
        echo "<tr class='$rowClass'>";
        echo "<td>{$dates[$index]}</td>";
        echo "<td>$val</td>";
        echo "<td>" . round($zScore, 3) . "</td>";
        echo "<td>$status</td>";
        echo "</tr>";
    }
    echo "</table>";
    echo "<p><strong>Anomalies found with Z=$threshold:</strong> $anomalyCount</p>";
    echo "</div>";
}

echo "<div class='debug-box success'>";
echo "<h2>Recommendation</h2>";
if ($stdDev < 1.0) {
    echo "<p>⚠️ Your data has LOW variance (σ = " . round($stdDev, 2) . "). All values are close together.</p>";
    echo "<p><strong>Solution:</strong> Use a lower Z-threshold (like 1.0 or 0.5) to detect smaller deviations.</p>";
} else {
    echo "<p>✓ Your data has reasonable variance. Z-threshold of 2.5 should work if there are true outliers.</p>";
}
echo "</div>";

echo "<hr>";
echo "<h2>Fix the Code</h2>";
echo "<p>To change the threshold in your actual system, edit:</p>";
echo "<code style='background: #000; padding: 10px; display: block; border-radius: 5px;'>";
echo "File: includes/ImprovedArimaAnalysis.php<br>";
echo "Line: 12<br>";
echo "Change: private \$zThreshold = 2.5; → private \$zThreshold = 0.5;";
echo "</code>";
?>
