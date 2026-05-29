<?php
include("includes/header3.php");
session_start();

if (!isset($_SESSION['tender_user_id'])) {
    header("Location: tender_login.php");
    exit;
}

$tender_user_id = $_SESSION['tender_user_id'];

// Fetch project info and picture from tender_users table
$stmt = $conn->prepare("SELECT project_name, username, picture FROM tender_users WHERE id = ?");
$stmt->bind_param("i", $tender_user_id);
$stmt->execute();
$stmt->bind_result($project_name, $username, $picture);
$stmt->fetch();
$stmt->close();

// Fetch all submitted form data fields and their values
$fields = [];
$stmt2 = $conn->prepare("SELECT field_label, field_value FROM tender_form_data WHERE tender_user_id = ?");
$stmt2->bind_param("i", $tender_user_id);
$stmt2->execute();
$result = $stmt2->get_result();
while ($row = $result->fetch_assoc()) {
    $fields[] = $row;
}
$stmt2->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Tender Profile</title>
  <style>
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
      padding: 20px;
    }
    .profile-container {
      max-width: 800px;
      margin: 40px auto;
      background: var(--card-bg);
      backdrop-filter: blur(10px);
      padding: 30px 40px 40px;
      border-radius: 20px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 700;
      color: var(--light-text);
      font-size: 2.5rem;
    }
    .info-block {
      margin-bottom: 20px;
    }
    .info-label {
      font-weight: 600;
      margin-bottom: 8px;
      font-size: 1.1rem;
      color: var(--accent);
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    .info-value {
      background: rgba(0,0,0,0.2);
      padding: 15px;
      border-radius: 10px;
      white-space: pre-wrap;
      font-size: 1.1rem;
      color: var(--light-text);
      border: 1px solid rgba(255,255,255,0.05);
    }
    .field {
      margin-bottom: 25px;
    }

    /* Picture styling */
    .picture-container {
      text-align: center;
      margin-bottom: 30px;
    }
    .picture-container img {
      width: 180px;
      height: 180px;
      object-fit: cover;
      border-radius: 50%;
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      cursor: pointer;
      transition: transform 0.3s ease;
      border: 4px solid var(--accent);
    }
    .picture-container img:hover {
      transform: scale(1.05);
      border-color: var(--primary);
      box-shadow: 0 15px 40px rgba(14, 165, 233, 0.4);
    }

    /* Modal styles */
    #modalOverlay {
      display: none;
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.9);
      z-index: 1000;
      justify-content: center;
      align-items: center;
      backdrop-filter: blur(5px);
      cursor: zoom-out;
    }
    #modalOverlay img {
      max-width: 90vw;
      max-height: 90vh;
      border-radius: 12px;
      box-shadow: 0 0 50px rgba(0,0,0,0.5);
    }

    .logout-btn {
      display: block;
      margin: 40px auto 0;
      background: linear-gradient(135deg, #ef4444, #b91c1c);
      color: white;
      border: none;
      padding: 14px 40px;
      font-size: 1.1rem;
      border-radius: 50px;
      cursor: pointer;
      text-align: center;
      transition: transform 0.3s ease;
      font-weight: 600;
      width: auto;
      min-width: 200px;
      box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
    }
    .logout-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(239, 68, 68, 0.6);
    }
  </style>
</head>
<body>

  <div class="profile-container">
    <h2>Your Profile</h2>

    <?php if (!empty($picture)): ?>
      <div class="picture-container">
        <img src="uploads/<?php echo htmlspecialchars($picture); ?>" alt="Uploaded Picture" id="profilePicture" loading="lazy" />
        <p style="margin-top:8px; color:#666;">Click image to enlarge</p>
      </div>
    <?php endif; ?>

    <div class="info-block">
      <div class="info-label">Project Name</div>
      <div class="info-value"><?php echo htmlspecialchars($project_name); ?></div>
    </div>

    <div class="info-block">
      <div class="info-label">Username</div>
      <div class="info-value"><?php echo htmlspecialchars($username); ?></div>
    </div>

    <?php if (!empty($fields)) : ?>
      <h3 style="margin-top:40px; font-weight:700; border-bottom: 2px solid black; padding-bottom: 8px;">Submitted Information</h3><br>
      <?php foreach ($fields as $field) : ?>
        <div class="field">
          <div class="info-label"><?php echo htmlspecialchars($field['field_label']); ?></div>
          <div class="info-value"><?php echo nl2br(htmlspecialchars($field['field_value'])); ?></div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>No submitted details available.</p>
    <?php endif; ?>

    <!-- Kebab Menu -->
    <div style="position: absolute; top: 20px; right: 20px;">
        <button onclick="toggleMenu()" style="background:none; border:none; color:white; font-size:24px; cursor:pointer;">&#8942;</button>
        <div id="kebabDropdown" style="display:none; position:absolute; right:0; background:#1e293b; border:1px solid rgba(255,255,255,0.1); border-radius:8px; width:150px; box-shadow:0 4px 15px rgba(0,0,0,0.3);">
            <a href="tender_profile_update.php" style="display:block; padding:10px; color:white; text-decoration:none;">Update Profile</a>
            <form action="logout.php" method="post" style="margin:0;">
                <button type="submit" style="width:100%; text-align:left; background:none; border:none; color:#ef4444; padding:10px; cursor:pointer;">Logout</button>
            </form>
        </div>
    </div>

    <script>
    function toggleMenu() {
        var x = document.getElementById("kebabDropdown");
        if (x.style.display === "none") { x.style.display = "block"; } else { x.style.display = "none"; }
    }
    </script>
  </div>

  <!-- Modal for enlarged image -->
  <div id="modalOverlay" onclick="this.style.display='none'">
    <img src="" alt="Full Size Picture" id="modalImage" />
  </div>

  <script>
    const profilePic = document.getElementById('profilePicture');
    const modalOverlay = document.getElementById('modalOverlay');
    const modalImage = document.getElementById('modalImage');

    if(profilePic){
      profilePic.addEventListener('click', () => {
        modalImage.src = profilePic.src;
        modalOverlay.style.display = 'flex';
      });
    }
  </script>

</body>
</html>
