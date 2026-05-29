<?php include("includes/header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Eye | Bringing Projects to Light</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Scoped styles for index.php using global variables */
        
        /* Hero Section */
        .hero {
            position: relative;
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Use a gradient that blends with the global dark background */
            background: radial-gradient(circle at top right, #1e293b, var(--dark-bg));
            padding: 40px 20px;
            overflow: hidden;
        }

        /* Abstract background shapes */
        .hero::before, .hero::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
            opacity: 0.4;
        }
        
        .hero::before {
            width: 400px;
            height: 400px;
            background: var(--primary);
            top: -100px;
            right: -100px;
            animation: float 10s infinite ease-in-out alternate;
        }

        .hero::after {
            width: 300px;
            height: 300px;
            background: var(--accent);
            bottom: 50px;
            left: -50px;
            animation: float 8s infinite ease-in-out alternate-reverse;
        }

        @keyframes float {
            0% { transform: translate(0, 0); }
            100% { transform: translate(30px, 50px); }
        }

        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
            max-width: 900px;
            animation: fadeInUp 1s ease-out;
        }

        .hero h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 4.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.1;
            background: linear-gradient(135deg, #fff 30%, #94a3b8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -1px;
        }

        .hero p {
            font-size: 1.4rem;
            color: #cbd5e1;
            margin-bottom: 40px;
            font-weight: 300;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }

        .btn {
            padding: 15px 40px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            box-shadow: 0 10px 30px rgba(37, 99, 235, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(37, 99, 235, 0.5);
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: white;
            backdrop-filter: blur(10px);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: white;
            transform: translateY(-3px);
        }

        /* Features Section */
        .features {
            padding: 100px 20px;
            background: var(--dark-bg);
            position: relative;
            z-index: 5;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h2 {
            font-family: 'Outfit', sans-serif;
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #fff;
        }

        .section-header p {
            color: #94a3b8;
            font-size: 1.1rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: var(--card-bg);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 40px 30px;
            border-radius: 20px;
            transition: transform 0.3s ease, background 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #f8fafc;
        }

        .feature-card p {
            color: #94a3b8;
            line-height: 1.6;
            font-size: 1rem;
        }

        /* Stats Section */
        .stats {
            padding: 80px 20px;
            background: linear-gradient(to right, #1e293b, #0f172a);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .stats-container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            max-width: 1000px;
            margin: 0 auto;
            text-align: center;
        }

        .stat-item {
            margin: 20px;
        }

        .stat-item h3 {
            font-size: 3rem;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            color: white;
            margin-bottom: 5px;
        }

        .stat-item p {
            color: var(--accent);
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 600;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Media Queries */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 3rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }

            .cta-buttons {
                flex-direction: column;
                width: 100%;
                max-width: 300px;
                margin: 0 auto;
            }

            .btn {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Transparency Starts With You</h1>
            <p>Empowering citizens to monitor, report, and engage with public government projects. Join the movement for responsible governance today.</p>
            <div class="cta-buttons">
                <a href="signup.php" class="btn btn-primary">Get Started</a>
                <a href="login_choice.php" class="btn btn-secondary">Login</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="section-header">
            <h2>Why Public Eye?</h2>
            <p>A comprehensive platform transforming how public projects are monitored.</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">👁️</div>
                <h3>Real-Time Monitoring</h3>
                <p>Track the progress of public infrastructure projects in your community with real-time updates and status reports.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">📢</div>
                <h3>Anonymous Reporting</h3>
                <p>Safely report discrepancies, delays, or corruption without fear. Your identity remains protected while your voice is heard.</p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🤝</div>
                <h3>Community Driven</h3>
                <p>Connect with other citizens, discuss projects, and collectively demand accountability from officials.</p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-container">
            <div class="stat-item">
                <h3>100%</h3>
                <p>Transparency</p>
            </div>
            <div class="stat-item">
                <h3>24/7</h3>
                <p>Access</p>
            </div>
            <div class="stat-item">
                <h3>Secure</h3>
                <p>Reporting</p>
            </div>
        </div>
    </section>

    <?php include("includes/footer.php"); ?>

</body>
</html>
