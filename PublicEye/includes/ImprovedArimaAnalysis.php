<?php
class ImprovedArimaAnalysis {
    private $dailyCounts = [];
    private $anomalies = [];
    private $forecasts = [];
    
    // Config
    private $forecastDays = 7;
    private $maWindow = 7;
    private $zThreshold = 2.0;  

    public function __construct() {
    }

    /**
     * Step 1: Time-Based Aggregation
     */
    public function aggregateDaily($rawData) {
        $counts = [];
        foreach ($rawData as $row) {
            $date = date('Y-m-d', strtotime($row['created_at']));
            if (!isset($counts[$date])) {
                $counts[$date] = 0;
            }
            $counts[$date]++;
        }
        
        ksort($counts);
        $this->dailyCounts = $counts;
    }

    /**
     * Step 2: Calculate Moving Average with Trend
     */
    public function forecastMultipleDays() {
        if (empty($this->dailyCounts)) {
            return;
        }

        $dates = array_keys($this->dailyCounts);
        $values = array_values($this->dailyCounts);
        $count = count($values);
        
        if ($count < 2) {
            // Not enough data for forecasting
            $lastDate = end($dates);
            for ($i = 1; $i <= $this->forecastDays; $i++) {
                $nextDate = date('Y-m-d', strtotime($lastDate . " +{$i} day"));
                $this->forecasts[] = [
                    'date' => $nextDate,
                    'prediction' => 0  
                ];
            }
            return;
        }

        // Calculate moving average window
        $windowSize = min($this->maWindow, $count);
        $recentValues = array_slice($values, -$windowSize);
        
        // Calculate base average
        $avgCount = array_sum($recentValues) / count($recentValues);
        
        // Calculate trend (average change per day)
        $trend = 0;
        if (count($recentValues) >= 2) {
            $differences = [];
            for ($i = 1; $i < count($recentValues); $i++) {
                $differences[] = $recentValues[$i] - $recentValues[$i - 1];
            }
            $trend = array_sum($differences) / count($differences);
        }
        
        // Get last actual value
        $lastValue = end($values);
        $lastDate = end($dates);
        
        // Generate forecasts with dampening
        $currentPrediction = $lastValue;
        
        for ($i = 1; $i <= $this->forecastDays; $i++) {
            $nextDate = date('Y-m-d', strtotime($lastDate . " +{$i} day"));
            
            // Apply trend with dampening (reduces over time)
            $dampeningFactor = 1.0 / (1 + $i * 0.1);
            $currentPrediction = $currentPrediction + ($trend * $dampeningFactor);
            
            // Ensure non-negative
            $currentPrediction = max(0, $currentPrediction);
            
            $this->forecasts[] = [
                'date' => $nextDate,
                'prediction' => round($currentPrediction, 2)
            ];
        }
    }

    /**
     * Step 3: Z-Score Based Anomaly Detection
     */
    public function detectAnomalies() {
        $values = array_values($this->dailyCounts);
        $count = count($values);

        if ($count < 3) return;

        // Calculate Mean
        $mean = array_sum($values) / $count;

        // Calculate Variance -> StdDev
        $varianceSum = 0;
        foreach ($values as $val) {
            $varianceSum += pow(($val - $mean), 2);
        }
        $stdDev = sqrt($varianceSum / ($count - 1)); // Sample std dev

        if ($stdDev == 0 || $stdDev < 0.001) return;

        $dates = array_keys($this->dailyCounts);
        
        foreach ($values as $index => $val) {
            $zScore = ($val - $mean) / $stdDev;
            
            if (abs($zScore) > $this->zThreshold) {
                $this->anomalies[$dates[$index]] = [
                    'count' => $val,
                    'z_score' => $zScore
                ];
            }
        }
    }

    /**
     * Database Persistence
     */
    public function saveToDatabase($conn) {
        // 1. Save Forecasts 
        if (!empty($this->forecasts)) {
            $conn->query("TRUNCATE TABLE report_forecast");
            
            $stmt = $conn->prepare("INSERT INTO report_forecast (forecast_date, predicted_reports) VALUES (?, ?)");
            
            foreach ($this->forecasts as $forecast) {
                $stmt->bind_param("sd", $forecast['date'], $forecast['prediction']);
                $stmt->execute();
            }
            $stmt->close();
        }

        // 2. Save Anomalies
        if (!empty($this->anomalies)) {
            $conn->query("TRUNCATE TABLE report_anomalies");
            
            $stmt = $conn->prepare("INSERT INTO report_anomalies (report_date, report_count, z_score) VALUES (?, ?, ?)");
            
            foreach ($this->anomalies as $date => $data) {
                $stmt->bind_param("sid", $date, $data['count'], $data['z_score']);
                $stmt->execute();
            }
            $stmt->close();
        }
    }

    
    public function getForecasts() {
        return $this->forecasts;
    }

    public function getAnomalies() {
        return $this->anomalies;
    }
    
    public function getDailyCounts() {
        return $this->dailyCounts;
    }
}
?>
