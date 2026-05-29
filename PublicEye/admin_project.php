<?php
session_start(); // Always at the top

include("includes/connect.php");
include("includes/header2.php");

// Fetch all projects
$query = "SELECT id, project_name, created_at FROM tender_users ORDER BY created_at DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>All Projects</title>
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
        background-color: var(--dark-bg);
        color: var(--light-text);
        font-family: 'Outfit', sans-serif;
        margin: 20px;
    }
    h1 {
      text-align: center;
      color: var(--light-text);
      margin-bottom: 40px;
      font-weight: 700;
    }

    table {
      border-collapse: separate;
      border-spacing: 0;
      margin: 0 auto;
      width: 90%;
      max-width: 1000px;
      background: var(--card-bg);
      backdrop-filter: blur(10px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      border-radius: 12px;
      overflow: hidden;
      border: 1px solid rgba(255,255,255,0.1);
    }

    thead {
      background: linear-gradient(90deg, #1e293b, #334155);
      color: white;
    }

    th, td {
      padding: 18px 25px;
      text-align: left;
      border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    th {
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.85rem;
        color: var(--accent);
    }

    tbody tr:nth-child(even) {
      background-color: rgba(255,255,255,0.02);
    }
    
    tbody tr:hover {
        background-color: rgba(255,255,255,0.05);
    }

    td a {
      text-decoration: none;
      color: var(--accent);
      font-weight: 600;
      transition: color 0.2s;
    }

    td a:hover {
      color: var(--primary);
      text-decoration: underline;
    }

    .center {
      text-align: center;
      color: #94a3b8;
      font-size: 1.1rem;
      margin-top: 30px;
    }
  </style>
</head>
<body>
 <div class="page-hero-bg" style="min-height: 80vh; padding: 20px;">
  <h1>All Projects</h1>

  <?php if ($result && $result->num_rows > 0): ?>
    <table>
      <thead>
        <tr>
          <th>SN</th>
          <th>Project Name</th>
          <th>Date Created</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php $sn = 1; while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo $sn++; ?></td>
            <td><?php echo htmlspecialchars($row['project_name']); ?></td>
            <td><?php echo date("Y-m-d", strtotime($row['created_at'])); ?></td>
            <td>
              <a href="admin_project_details.php?id=<?php echo $row['id']; ?>">
                View Details
              </a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="center">No projects found.</p>
  <?php endif; ?>
 </div>
</body>
</html>

<?php
$conn->close();
?>
