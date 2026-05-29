CREATE TABLE IF NOT EXISTS report_forecast (
    id INT AUTO_INCREMENT PRIMARY KEY,
    forecast_date DATE NOT NULL,
    predicted_reports FLOAT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_forecast (forecast_date)
);

CREATE TABLE IF NOT EXISTS report_anomalies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_date DATE NOT NULL,
    report_count INT NOT NULL,
    z_score FLOAT,
    detected_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_anomaly (report_date)
);
