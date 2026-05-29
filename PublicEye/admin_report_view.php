<?php
session_start();
include("includes/connect.php");
include("includes/header2.php");

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Fetch all reports with user details
$stmt = $conn->prepare("
    SELECT r.id, r.user_id, r.report_text, r.report_image, r.report_video, r.created_at, 
           u.first_name, u.last_name, u.profile_picture
    FROM reporting r 
    LEFT JOIN users u ON r.user_id = u.id 
    ORDER BY r.created_at DESC
");

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
}

$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Admin Report View</title>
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
      max-width: 900px;
      margin: auto;
      background: transparent; /* Clean look */
      padding: 30px;
    }

    /* HEADER BAR */
    .header-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 40px;
    }

    h1 {
      color: var(--light-text);
      margin: 0;
      font-weight: 700;
      font-size: 2.2rem;
    }

    .analysis-btn {
      background: linear-gradient(135deg, var(--primary), var(--accent));
      color: #fff;
      padding: 12px 25px;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 600;
      font-size: 0.95rem;
      box-shadow: 0 4px 15px rgba(79,70,229,0.3);
      transition: all 0.25s ease;
    }

    .analysis-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(79,70,229,0.5);
    }

    .report {
      background: var(--card-bg);
      backdrop-filter: blur(10px);
      padding: 30px;
      margin-bottom: 30px;
      border-radius: 20px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .report-header {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
    }

    .profile-pic, .anonymous-pic {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 15px;
      border: 2px solid var(--accent);
      background-color: #1e293b;
    }

    .user-info {
      display: flex;
      flex-direction: column;
    }

    .user-name {
      font-size: 1.3rem;
      font-weight: 700;
      color: var(--light-text);
    }

    .report-date {
      margin-left: auto;
      font-size: 0.9rem;
      color: #94a3b8;
    }

    .report-text {
      font-size: 1.1rem;
      color: #cbd5e1;
      margin-bottom: 20px;
      white-space: pre-wrap;
      line-height: 1.6;
    }

    .report-media img,
    .report-media video {
      max-width: 100%;
      max-height: 500px;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      border: 1px solid rgba(255,255,255,0.1);
    }

    .no-reports {
      text-align: center;
      font-size: 1.2rem;
      color: #94a3b8;
      padding: 40px 20px;
    }
  </style>
</head>

<body>
  <div class="container page-hero-bg">

    <!-- HEADER WITH BUTTON -->
    <div class="header-bar">
      <h1>Report Submissions</h1>
      <a href="admin_report_analysis.php" class="analysis-btn">
        📊 Analysis Dashboard
      </a>
    </div>

    <?php if ($result->num_rows > 0): ?>
      <?php while ($report = $result->fetch_assoc()):
        $is_anonymous = is_null($report['user_id']);
        $user_name = $is_anonymous ? 'Anonymous' : trim($report['first_name'] . ' ' . $report['last_name']);
        $profile_picture = $is_anonymous ? null : $report['profile_picture'];
      ?>
        <div class="report">
          <div class="report-header">
            <?php if ($is_anonymous): ?>
              <div class="anonymous-pic"></div>
            <?php elseif (!empty($profile_picture)): ?>
              <img src="uploads/<?php echo htmlspecialchars($profile_picture); ?>" class="profile-pic">
            <?php else: ?>
              <div class="profile-pic" style="background:#ccc;"></div>
            <?php endif; ?>

            <div class="user-info">
              <div class="user-name"><?php echo htmlspecialchars($user_name); ?></div>
            </div>

            <div class="report-date">
              <?php
                $date = new DateTime($report['created_at'], new DateTimeZone('Asia/Kathmandu'));
                $now = new DateTime('now', new DateTimeZone('Asia/Kathmandu'));
                $diff = $now->diff($date);

                if ($diff->y > 0) echo $diff->y . " year(s) ago";
                elseif ($diff->m > 0) echo $diff->m . " month(s) ago";
                elseif ($diff->d > 0) echo $diff->d . " day(s) ago";
                elseif ($diff->h > 0) echo $diff->h . " hour(s) ago";
                elseif ($diff->i > 0) echo $diff->i . " minute(s) ago";
                else echo "Just now";
              ?>
            </div>
          </div>

          <div class="report-text">
            <?php echo nl2br(htmlspecialchars($report['report_text'])); ?>
          </div>

          <div class="report-media">
            <?php if (!empty($report['report_image'])): ?>
              <img src="uploads/<?php echo htmlspecialchars($report['report_image']); ?>">
            <?php endif; ?>

            <?php if (!empty($report['report_video'])): ?>
              <video controls>
                <source src="uploads/<?php echo htmlspecialchars($report['report_video']); ?>" type="video/mp4">
              </video>
            <?php endif; ?>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="no-reports">No reports have been submitted yet.</div>
    <?php endif; ?>

  </div>
</body>
</html>
