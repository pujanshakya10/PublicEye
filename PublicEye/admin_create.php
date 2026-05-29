<?php include("includes/header2.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Create Tender Holder</title>
  <link rel="stylesheet" href="signup_login.css">
  <style>
    /* Admin specific overrides */
    h2, h3 {
        color: var(--light-text);
        text-align: center;
        margin-bottom: 20px;
        font-family: 'Outfit', sans-serif;
    }
    
    .form-group label {
        /* Handled by global css now */
    }
    
    .custom-fields {
      margin-top: 30px;
    }

    .custom-field-group {
      margin-bottom: 20px;
      border: 1px dashed rgba(255,255,255,0.2);
      padding: 15px;
      border-radius: 10px;
      background: rgba(255,255,255,0.02);
    }
    
     .btn {
      display: block;
      width: 100%;
      padding: 14px;
      font-size: 18px;
      font-weight: 600;
      background: linear-gradient(135deg, var(--primary), var(--accent));
      color: white;
      border: none;
      border-radius: 50px; /* matched rounded buttons */
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }

    .btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(37, 99, 235, 0.5);
    }

    .add-field-btn {
      margin-top: 10px;
      padding: 10px 20px;
      background-color: var(--accent);
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }
    
    .add-field-btn:hover {
        background-color: var(--primary);
    }
    
    hr {
        border: 0;
        border-top: 1px solid rgba(255,255,255,0.1);
    }
  </style>
</head>
<body>
  <div class="form-container page-hero-bg">
    <form action="admin_process_create.php" method="POST">
      <h2>Create Tender Holder & Define Form Labels</h2>
      
      <fieldset class="form-section">
      <!-- Step 1: Basic Credentials -->
      <div class="form-group">
        <label for="project_name">Project Name</label>
        <input type="text" name="project_name" id="project_name" required>
      </div>

      <div class="form-group">
        <label for="username">Tender Username</label>
        <input type="text" name="username" id="username" required>
      </div>

      <div class="form-group">
        <label for="password">Tender Password</label>
        <input type="password" name="password" id="password" required>
      </div>

      <hr style="margin: 30px 0;">
      <h3>Standard Form Field Labels</h3>

      <!-- Step 2: Only Label Definitions -->
      <div class="form-group">
        <label for="contractor_label">Contractor Name Label</label>
        <input type="text" name="contractor_label" id="contractor_label" value="Contractor Name"readonly>
      </div>

      <div class="form-group">
        <label for="location_label">Project Location Label</label>
        <input type="text" name="location_label" id="location_label" value="Project Location"readonly>
      </div>
      <div class="form-group">
        <label for="contact_phone_label">Contact Number Label</label>
        <input type="text" name="contact_phone_label" id="contact_phone_label" value="Contact Number" readonly>
      </div>
      <div class="form-group">
        <label for="contact_email_label">Contact Email Label</label>
        <input type="text" name="contact_email_label" id="contact_email_label" value="Contact Email" readonly>
      </div>

      <div class="form-group">
        <label for="budget_label">Estimated Budget Label</label>
        <input type="text" name="budget_label" id="budget_label" value="Estimated Budget"readonly>
      </div>

      <div class="form-group">
        <label for="start_date_label">Start Date Label</label>
        <input type="text" name="start_date_label" id="start_date_label" value="Start Date"readonly>
      </div>
      <div class="form-group">
  <label for="end_date_label">Planned End Date Label</label>
  <input type="text" name="end_date_label" id="end_date_label" value="Planned End Date"readonly>
</div>
<div class="form-group">
  <label for="profile">Picture</label>
  <input type="file" name="profile" id="profile">
</div>



      <hr style="margin: 30px 0;">
      <h3>Custom Field Labels</h3>
      <div id="custom-fields" class="custom-fields"></div>

      <button type="button" class="add-field-btn" onclick="addCustomField()">+ Add Custom Label</button>
      </fieldset>

      <br><br>
      <button type="submit" class="btn">Generate</button>
    </form>
  </div>

  <script>
    let fieldCount = 0;

    function addCustomField() {
      fieldCount++;
      const container = document.getElementById('custom-fields');
      const group = document.createElement('div');
      group.className = 'custom-field-group';
      group.innerHTML = `
        <label>Custom Field ${fieldCount} Label</label>
        <input type="text" name="custom_label_${fieldCount}" placeholder="Enter label name">
      `;
      container.appendChild(group);
    }

    document.querySelector('form').addEventListener('submit', function(e) {
        const projectName = document.getElementById('project_name').value;
        const password = document.getElementById('password').value;
        
        let errors = [];

        // Validate Project Name (String only)
        const nameRegex = /^[A-Za-z\s]+$/;
        if (!nameRegex.test(projectName)) {
            errors.push("Project name must contain only letters.");
        }

        // Validate Password (String, Number, Special Character mix)
        const pwRegex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_]).+$/;
        if (!pwRegex.test(password)) {
            errors.push("Password must contain at least one letter, one number, and one special character.");
        }

        if (errors.length > 0) {
            e.preventDefault();
            // Create or update error message container
            let errorContainer = document.getElementById('error-container');
            if (!errorContainer) {
                errorContainer = document.createElement('div');
                errorContainer.id = 'error-container';
                errorContainer.style.color = 'red';
                errorContainer.style.textAlign = 'center';
                errorContainer.style.marginBottom = '20px';
                // Insert before the button
                const btn = document.querySelector('.btn');
                btn.parentNode.insertBefore(errorContainer, btn);
            }
            errorContainer.innerHTML = errors.join("<br>");
            window.scrollTo(0, 0);
        }
    });
  </script>
</body>
</html>
