<?php include("includes/header.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Signup Form</title>
 <link rel="stylesheet" href="signup_login.css">
</head>
<body>
  <div class="form-container page-hero-bg">
    <form action="signup_process.php" method="POST" enctype="multipart/form-data">
      <fieldset class="form-section">
        <legend>SignUp</legend>
        <div class="row">
          <input type="text" name="first_name" placeholder="First Name" required />
          <input type="text" name="last_name" placeholder="Last Name" required />
        </div>
        <input type="email" name="email" placeholder="Email" required />
        <input type="tel" id="phone" name="phone" placeholder="+977XXXXXXXXX" required maxlength="14" />
        <input type="text" name="address" placeholder="Address" required />
        <br>
        <!-- Profile Picture Upload (Optional) -->
      <label for="profilePic" style="margin-top: 20px; margin-left:10px;display: block; font-size: 1.1rem;">
        Upload Profile Picture (Optional)<br>
        <small style="font-weight: normal; color: #666;">You can upload a photo for your profile (JPG, PNG).</small>
      </label>

      <input type="file" name="profile_picture" id="profilePic" accept="image/*"
        style="margin-top: 10px; border: 2px dashed #ccc; padding: 20px; border-radius: 10px; width: 100%; background-color: #f9f9f9;" />

      <p style="font-size: 0.9rem; color: #555; margin-top: 5px;margin-left:10px;">
        Please avoid uploading sensitive documents. Make sure the photo is appropriate and you have the rights to use it.
      </p>
<br>
        <input type="text" name="username" placeholder="Username" required />
        <input type="password" name="password" placeholder="Password" required />

      </fieldset>
      <button type="submit" id="submitBtn">SignUp</button>
      <p id="error-msg" style="color: red; text-align: center; margin-top: 10px;"></p>
      <br>
         <div style="margin-top: 15px; text-align: center;">
          <br>
           <a href="login.php">Login as Normal Account</a>
           <span>/</span>
           <a href="tender_login.php">Login as Tender Account</a>
</div>
    </form>
    
  </div>
<script>
  const phoneInput = document.getElementById('phone');
  const prefix = "+977";
  const form = document.querySelector('form');
  const errorMsg = document.getElementById('error-msg');

  // Always start with +977
  phoneInput.value = prefix;

  phoneInput.addEventListener("input", function () {
    // Ensure +977 stays at start
    if (!this.value.startsWith(prefix)) {
      this.value = prefix;
    }

    // Extract digits after +977 and allow only 10
    const digits = this.value.slice(prefix.length).replace(/\D/g, '').slice(0, 10);
    this.value = prefix + digits;
  });

  // Prevent deletion of +977 part
  phoneInput.addEventListener("keydown", function (e) {
    if (this.selectionStart <= prefix.length && (e.key === "Backspace" || e.key === "Delete")) {
      e.preventDefault();
    }
  });

  // Refill +977 if empty on focus
  phoneInput.addEventListener("focus", function () {
    if (this.value.trim() === "") {
      this.value = prefix;
    }
  });

  form.addEventListener('submit', function(e) {
      const firstName = document.querySelector('input[name="first_name"]').value;
      const lastName = document.querySelector('input[name="last_name"]').value;
      const email = document.querySelector('input[name="email"]').value;
      const password = document.querySelector('input[name="password"]').value;

      let errors = [];

      // Validate Names (String only)
      const nameRegex = /^[A-Za-z\s]+$/;
      if (!nameRegex.test(firstName)) {
          errors.push("First name must contain only letters.");
      }
      if (!nameRegex.test(lastName)) {
          errors.push("Last name must contain only letters.");
      }

      // Validate Email (Basic format check)
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(email)) {
          errors.push("Please enter a valid email address.");
      }

      // Validate Password (String, Number, Special Character mix)
      // At least 1 letter, 1 number, 1 special char
      const pwRegex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[\W_]).+$/;
      if (!pwRegex.test(password)) {
          errors.push("Password must contain at least one letter, one number, and one special character.");
      }

      if (errors.length > 0) {
          e.preventDefault();
          errorMsg.innerHTML = errors.join("<br>");
      } else {
          errorMsg.innerHTML = "";
      }
  });
</script>

</body>
</html>
