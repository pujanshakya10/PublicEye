<?php
session_start();

include("includes/connect.php");
include("includes/header2.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status']) && isset($_POST['project_id'])) {
        $update_project_id = intval($_POST['project_id']);
        // Determine new status based on current status
        $current_status_stmt = $conn->prepare("SELECT status FROM tender_users WHERE id = ?");
        $current_status_stmt->bind_param("i", $update_project_id);
        $current_status_stmt->execute();
        $current_status_stmt->bind_result($current_status);
        $current_status_stmt->fetch();
        $current_status_stmt->close();

        $new_status = ($current_status === 'Completed') ? 'Ongoing' : 'Completed';

        $update_stmt = $conn->prepare("UPDATE tender_users SET status = ? WHERE id = ?");
        $update_stmt->bind_param("si", $new_status, $update_project_id);
        $update_stmt->execute();
        $update_stmt->close();
        // Redirect to avoid form resubmission
        header("Location: admin_project_details.php?id=" . $update_project_id);
        exit;
    } elseif (isset($_POST['delete_project']) && isset($_POST['project_id'])) {
        $delete_project_id = intval($_POST['project_id']);
        // Delete project from tender_users, related data will be deleted due to ON DELETE CASCADE
        $delete_stmt = $conn->prepare("DELETE FROM tender_users WHERE id = ?");
        $delete_stmt->bind_param("i", $delete_project_id);
        $delete_stmt->execute();
        $delete_stmt->close();
        // Redirect to project list after deletion
        header("Location: admin_project.php");
        exit;
    }
}

// Fetch main project details
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "Invalid project ID.";
    exit;
}

$project_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM tender_users WHERE id = ?");
$stmt->bind_param("i", $project_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Project not found.";
    exit;
}

$project = $result->fetch_assoc();

// Fetch filled custom fields from tender_form_data
$cf_stmt = $conn->prepare("SELECT field_label, field_value FROM tender_form_data WHERE tender_user_id = ?");
$cf_stmt->bind_param("i", $project_id);
$cf_stmt->execute();
$custom_fields = $cf_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Project Details - Admin View</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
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
      padding: 0;
    }

    .container {
      max-width: 900px;
      margin: 40px auto;
      background: var(--card-bg);
      backdrop-filter: blur(10px);
      padding: 40px;
      border-radius: 20px;
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }

    h2 {
      margin-bottom: 30px;
      border-bottom: 2px solid var(--accent);
      padding-bottom: 10px;
      color: var(--light-text);
      font-weight: 700;
    }

    .section {
      margin-bottom: 30px;
    }

    .label {
      font-weight: 600;
      color: var(--accent);
      margin-top: 10px;
      display: inline-block;
      width: 150px;
    }

    .value {
      color: #cbd5e1;
    }

    .field {
      margin-bottom: 15px;
      background: rgba(0,0,0,0.2);
      padding: 15px;
      border-radius: 10px;
      border: 1px solid rgba(255,255,255,0.05);
    }

    .custom-section {
      border-top: 1px solid rgba(255,255,255,0.1);
      padding-top: 30px;
    }

    a.button {
      margin-top: 30px;
      display: inline-block;
      padding: 12px 30px;
      background: linear-gradient(135deg, var(--primary), var(--accent));
      color: white;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }

    a.button:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(37, 99, 235, 0.5);
    }
    
    /* Image styling improvements */
    .picture-container img {
        border-color: var(--accent) !important;
    }
  </style>
</head>
<body>
  <div class="container page-hero-bg" style="position: relative;">
    <h2>Project: <?php echo htmlspecialchars($project['project_name']); ?></h2>

    <?php if (isset($_SESSION['username']) && $_SESSION['username'] === 'admin'): ?>
      <div style="position: absolute; top: 20px; right: 20px;">
        <div style="position: relative; display: inline-block;">
          <button id="menuButton" style="background: none; border: none; font-size: 24px; cursor: pointer; color: white;">&#8942;</button>
          <div id="menuDropdown" style="display: none; position: absolute; right: 0; background: white; border: 1px solid #ccc; border-radius: 5px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); z-index: 100;">
            <form method="POST" onsubmit="return confirm('Are you sure you want to delete this project? This action cannot be undone.');" style="margin: 0;">
              <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
              <button type="submit" name="delete_project" style="background: none; border: none; padding: 10px 20px; width: 150px; text-align: left; cursor: pointer; font-size: 14px; color: #d9534f; white-space: nowrap;">
                Delete this project
              </button>
            </form>
          </div>
        </div>
      </div>
    <?php endif; ?>

    <?php if (!empty($project['picture'])) : ?>
      <div class="picture-container" style="text-align:center; margin-bottom:30px;">
        <img src="uploads/<?php echo htmlspecialchars($project['picture']); ?>" alt="User Picture" id="profilePicture" style="width:180px; height:180px; object-fit:cover; border-radius:12px; box-shadow:0 6px 15px rgba(0,0,0,0.2); cursor:pointer; border:3px solid #ddd; transition: transform 0.3s ease;">
        <p style="margin-top:8px; color:#666;">Click image to enlarge</p>
      </div>
    <?php endif; ?>

    <?php
    // Extract contractor name and location from custom fields if available
    $contractor_name = '';
    $location = '';
    $other_fields = [];

    if ($custom_fields->num_rows > 0) {
        while ($row = $custom_fields->fetch_assoc()) {
            if (strcasecmp($row['field_label'], 'Contractor Name') === 0) {
                $contractor_name = $row['field_value'];
            } elseif (strcasecmp($row['field_label'], 'Location') === 0) {
                $location = $row['field_value'];
            } else {
                $other_fields[] = $row;
            }
        }
    }

    // Fetch contact number and email from custom fields
    $contact_number = '';
    $contact_email = '';
    foreach ($other_fields as $key => $field) {
        if (strcasecmp($field['field_label'], 'Contact Number') === 0) {
            $contact_number = $field['field_value'];
            unset($other_fields[$key]);
        } elseif (strcasecmp($field['field_label'], 'Contact Email') === 0) {
            $contact_email = $field['field_value'];
            unset($other_fields[$key]);
        }
    }
    ?>

    <?php if (!empty($contractor_name) || !empty($contact_number) || !empty($contact_email)): ?>
      <div class="section custom-section">
        <h2>Contractor Info</h2>
        <?php if (!empty($contractor_name)): ?>
          <div class="field">
            <span class="label">Contractor Name:</span>
            <span class="value"><?php echo nl2br(htmlspecialchars($contractor_name)); ?></span>
          </div>
        <?php endif; ?>
        <?php if (!empty($contact_number)): ?>
          <div class="field">
            <span class="label">Contact Number:</span>
            <span class="value"><?php echo nl2br(htmlspecialchars($contact_number)); ?></span>
          </div>
        <?php endif; ?>
        <?php if (!empty($contact_email)): ?>
          <div class="field">
            <span class="label">Contact Email:</span>
            <span class="value"><?php echo nl2br(htmlspecialchars($contact_email)); ?></span>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="section custom-section">
      <h2>Key Project Details</h2>
      <div class="field"><span class="label">Project Name:</span> <span class="value"><?php echo htmlspecialchars($project['project_name']); ?></span></div>
      <div class="field"><span class="label">Status:</span> <span class="value"><?php echo htmlspecialchars($project['status']); ?></span></div>
      <?php if ($project['status'] === 'Ongoing'): ?>
        <form method="POST" style="margin-top: 10px;">
          <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
          <button type="submit" name="update_status" style="padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Mark as Completed
          </button>
          <br>
        </form>
      <?php elseif ($project['status'] === 'Completed'): ?>
        <form method="POST" style="margin-top: 10px;">
          <input type="hidden" name="project_id" value="<?php echo $project_id; ?>">
          <button type="submit" name="update_status" style="padding: 10px 20px; background-color: #ffc107; color: black; border: none; border-radius: 5px; cursor: pointer;">
            Mark as Ongoing
          </button>
          <br>
        </form>
      <?php endif; ?>
      <div class="field"><span class="label">Created At:</span> <span class="value"><?php echo htmlspecialchars($project['created_at']); ?></span></div>
      <?php if (!empty($location)): ?>
        <div class="field"><span class="label">Project Location:</span> <span class="value"><?php echo nl2br(htmlspecialchars($location)); ?></span></div>
      <?php endif; ?>
      <?php if (count($other_fields) > 0): ?>
        <?php foreach ($other_fields as $row): ?>
          <div class="field">
            <span class="label"><?php echo htmlspecialchars($row['field_label']); ?>:</span>
            <span class="value"><?php echo nl2br(htmlspecialchars($row['field_value'])); ?></span>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No data submitted.</p>
      <?php endif; ?>
    </div>

    <div style="margin-top: 30px;">
      <a href="project.php" class="button">Back to Projects</a>
      <a href="admin_post_view.php?id=<?php echo $project_id; ?>" class="button" style="margin-left: 15px; background: linear-gradient(135deg, #10b981, #059669);">View Project Posts</a>
    </div>
  </div>

  <!-- Modal for image zoom -->
  <div id="modalOverlay" onclick="this.style.display='none'" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; background:rgba(0,0,0,0.85); z-index:1000; justify-content:center; align-items:center; cursor:zoom-out;">
    <img src="" alt="Enlarged Photo" id="modalImage" style="max-width:90vw; max-height:90vh; border-radius:12px; box-shadow:0 10px 30px rgba(255,255,255,0.3);">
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

    // Add click event listener for the 3 dots menu button
    const menuButton = document.getElementById('menuButton');
    const menuDropdown = document.getElementById('menuDropdown');

    if(menuButton && menuDropdown){
      menuButton.addEventListener('click', (event) => {
        event.stopPropagation(); // Prevent event bubbling
        if(menuDropdown.style.display === 'block'){
          menuDropdown.style.display = 'none';
        } else {
          menuDropdown.style.display = 'block';
        }
      });

      // Hide the dropdown if clicking outside
      document.addEventListener('click', () => {
        menuDropdown.style.display = 'none';
      });
    }
  </script>
</body>
</html>

<?php
$stmt->close();
$cf_stmt->close();
$conn->close();
?>
