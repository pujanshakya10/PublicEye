<?php
session_start();
include("includes/header1.php");


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];


$stmt = $conn->prepare("SELECT first_name, last_name, phone, email, profile_picture, username, address FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($first_name, $last_name, $phone, $email, $profile_picture, $username, $address);
$stmt->fetch();
$stmt->close();

$full_name = trim($first_name . ' ' . $last_name);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>User Profile</title>
  <style>
    /* Global styles inherited */
    
    .profile-container {
      max-width: 800px;
      margin: 40px auto;
      background: var(--card-bg);
      backdrop-filter: blur(10px);
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 20px 50px rgba(0,0,0,0.3);
      border: 1px solid rgba(255,255,255,0.1);
    }

    h2 {
      text-align: center;
      color: var(--light-text);
      margin-bottom: 40px;
      font-family: 'Outfit', sans-serif;
      font-size: 2.5rem;
    }

    .picture-container {
      text-align: center;
      margin-bottom: 35px;
    }

    .picture-container img {
      width: 180px;
      height: 180px;
      object-fit: cover;
      border-radius: 50%; /* Circle profile structure */
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      cursor: pointer;
      transition: transform 0.3s;
      border: 4px solid var(--accent);
    }

    .picture-container img:hover {
      transform: scale(1.05);
      border-color: var(--primary);
      box-shadow: 0 15px 40px rgba(14, 165, 233, 0.4);
    }

    .info-label {
      font-weight: 600;
      margin-top: 20px;
      font-size: 1rem;
      color: var(--accent);
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .info-value {
      background: rgba(0,0,0,0.2);
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 10px;
      font-size: 1.1rem;
      color: var(--light-text);
      border: 1px solid rgba(255,255,255,0.05);
    }

    .logout-btn {
      display: block;
      margin: 40px auto 0;
      background: linear-gradient(135deg, #ef4444, #b91c1c); /* Red for logout */
      color: white;
      padding: 12px 40px;
      font-size: 1.1rem;
      border: none;
      border-radius: 50px;
      cursor: pointer;
      font-weight: 600;
      transition: transform 0.3s ease;
      box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
    }

    .logout-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(239, 68, 68, 0.6);
    }

    /* Modal */
    #modalOverlay {
      display: none;
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.9);
      z-index: 1000;
      justify-content: center;
      align-items: center;
      backdrop-filter: blur(5px);
    }

    #modalOverlay img {
      max-width: 90%;
      max-height: 90%;
      border-radius: 12px;
      box-shadow: 0 0 50px rgba(0,0,0,0.5);
    }
  </style>
</head>
<body>
  <div class="profile-container page-hero-bg">
    <h2>User Profile</h2>

    <?php if (!empty($profile_picture)): ?>
      <div class="picture-container">
        <img src="uploads/<?php echo htmlspecialchars($profile_picture); ?>" alt="Profile Picture" id="profilePicture" loading="lazy">
        <p style="color: #666; font-size: 14px;">Click to enlarge</p>
      </div>
    <?php endif; ?>

    <div class="info-label">Full Name</div>
    <div class="info-value"><?php echo htmlspecialchars($full_name); ?></div>

    <div class="info-label">Phone Number</div>
    <div class="info-value"><?php echo htmlspecialchars($phone); ?></div>

    <div class="info-label">Email</div>
    <div class="info-value"><?php echo htmlspecialchars($email); ?></div>

    
    <div class="info-label">Address</div>
    <div class="info-value"><?php echo htmlspecialchars($address); ?></div>

    <div class="info-label">Username</div>
    <div class="info-value"><?php echo htmlspecialchars($username); ?></div>

    <!-- Kebab Menu -->
    <div style="position: absolute; top: 20px; right: 20px;">
        <button onclick="toggleMenu()" style="background:none; border:none; color:white; font-size:24px; cursor:pointer;">&#8942;</button>
        <div id="kebabDropdown" style="display:none; position:absolute; right:0; background:#1e293b; border:1px solid rgba(255,255,255,0.1); border-radius:8px; width:150px; box-shadow:0 4px 15px rgba(0,0,0,0.3);">
            <a href="user_profile_update.php" style="display:block; padding:10px; color:white; text-decoration:none;">Update Profile</a>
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

  <div id="modalOverlay" onclick="this.style.display='none'">
    <img src="" id="modalImage" alt="Full Size Profile Picture">
  </div>

  <script>
    const profilePic = document.getElementById('profilePicture');
    const modalOverlay = document.getElementById('modalOverlay');
    const modalImage = document.getElementById('modalImage');

    if (profilePic) {
      profilePic.addEventListener('click', () => {
        modalImage.src = profilePic.src;
        modalOverlay.style.display = 'flex';
      });
    }
  </script>

</body>
</html>
