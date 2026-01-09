<?php
include "db.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT u.*, a.street_address, a.city, a.state_province, a.postal_code, a.country
                              FROM users u
                              LEFT JOIN addresses a ON u.user_id = a.user_id
                              WHERE u.user_id = '$user_id'");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pawfect Home | My Profile</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background:  rgb(255, 245, 245);
    }

   
    header {
      background-color: #fff; 
      border-bottom: 2px solid #f0c674; 
      padding: 5px 0; 
    }

    .navbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 30px; 
    }

    .logo { 
      display: flex;
      align-items: center;
      gap: 12px; 
    }

    .logo-img { 
      height: 100px;
      width: 100px;
    }

    .user-greeting { 
      display: flex;
      align-items: center;
      gap: 8px; 
    }
    
    .user-greeting span {
        font-size: 1rem; /* Adjust as needed */
        color: #333;
    }

    .profile-icon { 
      width: 40px;  
      height: 40px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #ff7e5f;
    }

    .user-nav ul {
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      align-items: center;
      gap: 25px; /* Space between nav items */
    }

    .user-nav ul li a {
      text-decoration: none;
      color: #333;
      font-size: 1rem; 
      padding: 5px 0; 
    }

    .user-nav ul li a.logout-btn { 
      background-color: rgb(247, 190, 56); 
      color: #333; 
      padding: 8px 15px;
      border-radius: 5px;
      font-weight: bold;
      line-height: 1; 
    }
    .user-nav ul li a.logout-btn:hover {
      background-color: #e0a800; 
    }
    /* End of Header Styles */


    /* Profile Page Specific Styles */
    .profile-container {
      background-color: rgb(254, 227, 227);
      max-width: 800px;
      margin: 60px auto;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 5px 28px rgba(255, 236, 236, 0.1);
      text-align: center;
    }

    .profile-title-container {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 25px; 
      margin-bottom: 30px; 
    }

    .profile-title-logo { 
      width: 100px;  
      height: 100px; 
    }

    .section-heading {
      font-size: 2.2rem;
      font-weight: bold;
      color: #333;
      margin-bottom: 0; 
    }

    .profile-card {
      background: white;
      padding: 25px;
      border-radius: 12px;
      text-align: left;
    }

    .profile-info p {
      font-size: 1.1rem;
      margin: 12px 0;
      color: #444;
    }

    .profile-info strong {
      font-weight: 600;
      color: #222;
    }

    .profile-actions {
      text-align: right;
      margin-top: 20px;
    }

    .edit-btn { 
      background-color: #ff7e5f;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      font-size: 0.95rem;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .edit-btn:hover {
      background-color: #e26548;
    }

    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0; top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.3);
      backdrop-filter: blur(3px);
    }

    .modal-content {
      background-color: white;
      margin: 8% auto;
      padding: 30px;
      border-radius: 12px;
      max-width: 500px;
      position: relative;
      box-shadow: 0 8px 24px rgba(255, 215, 215, 0.15);
    }

    .modal-content h2 {
      margin-top: 0;
      font-size: 1.8rem;
      color: #333;
      margin-bottom: 20px;
    }

    .form-group {
      margin-bottom: 15px;
      text-align: left;
    }

    .form-group label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
      color: #333;
    }

    .form-group input {
      width: 100%;
      box-sizing: border-box;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
    }

    .close {
      position: absolute;
      right: 20px;
      top: 15px;
      font-size: 1.5rem;
      color: #888;
      cursor: pointer;
    }

    .close:hover {
      color: #444;
    }

    .blur {
      filter: blur(5px);
      transition: filter 0.3s ease;
    }

    .save-btn { 
      background-color:rgb(247, 190, 56);
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      font-size: 0.95rem; 
    }

    .save-btn:hover {
      background-color: #e0a800; 
    }

  </style>
</head>
<body>

<div id="blur-background">
  <header>
    <div class="navbar">
      <div class="logo"> 
        <img src="images/logo.png" alt="Pet Patrol Logo" class="logo-img"> 
        <div class="user-greeting"> 
          <span>👋 Welcome, <?= htmlspecialchars($_SESSION['username'] ?? 'User'); ?>!</span>
        </div>
      </div>
      <nav class="user-nav">
        <ul>
          <li><a href="home.php">Home</a></li>
          <li><a href="petlist.php">Browse Pets</a></li>
          <li><a href="applications.php">My Applications</a></li>
          <li><a href="profile.php">My Profile</a></li>
          <li><a href="donations.php">Donations</a></li>
          <li><a href="logout.php" class="logout-btn">Logout</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <section>
    <div class="profile-container">
      <div class="profile-title-container">
        <img src="images/profile1.png" alt="Logo" class="profile-title-logo"> 
        <h2 class="section-heading">My Profile</h2>
      </div>
      <div class="profile-card">
        <div class="profile-info">
          <p><strong>Full Name:</strong> <?= htmlspecialchars($user['fullname']); ?></p>
          <p><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>
          <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone_num']); ?></p>
          <p><strong>Address:</strong> <?= htmlspecialchars($user['street_address'] . ', ' . $user['city'] . ', ' . $user['state_province'] . ', ' . $user['postal_code'] . ', ' . $user['country']); ?></p>
        </div>
        <div class="profile-actions">
          <button id="editProfileBtn" class="edit-btn">✏️ Edit Profile</button>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <span class="close" id="closeModal">×</span>
    <h2>Edit Profile</h2>
    <form method="POST" action="update_profile.php">
      <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required />
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required />
      </div>
      <div class="form-group">
        <label>Phone</label>
        <input type="text" name="phone_num" value="<?= htmlspecialchars($user['phone_num']) ?>" required />
      </div>
      <div class="form-group">
        <label>Street Address</label>
        <input type="text" name="street_address" value="<?= htmlspecialchars($user['street_address']) ?>" />
      </div>
      <div class="form-group">
        <label>City</label>
        <input type="text" name="city" value="<?= htmlspecialchars($user['city']) ?>" />
      </div>
      <div class="form-group">
        <label>State/Province</label>
        <input type="text" name="state_province" value="<?= htmlspecialchars($user['state_province']) ?>" />
      </div>
      <div class="form-group">
        <label>Postal Code</label>
        <input type="text" name="postal_code" value="<?= htmlspecialchars($user['postal_code']) ?>" />
      </div>
      <div class="form-group">
        <label>Country</label>
        <input type="text" name="country" value="<?= htmlspecialchars($user['country']) ?>" />
      </div>
      <div style="text-align: right;">
        <button type="submit" class="save-btn">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script>
  const modal = document.getElementById("editModal");
  const openBtn = document.getElementById("editProfileBtn");
  const closeBtn = document.getElementById("closeModal");
  const blurWrapper = document.getElementById("blur-background");

  openBtn.onclick = function () {
    modal.style.display = "block";
    blurWrapper.classList.add("blur");
  }

  closeBtn.onclick = function () {
    modal.style.display = "none";
    blurWrapper.classList.remove("blur");
  }

  window.onclick = function (event) {
    if (event.target === modal) {
      modal.style.display = "none";
      blurWrapper.classList.remove("blur");
    }
  }
</script>

<footer class="site-footer">
  <div class="footer-content">
    <p>Reach us at: 
      <a href="mailto:ponyososukesheltercenter@gmail.com">ponyososukesheltercenter@gmail.com</a>
    </p>
    <p>© 2025 ALL RIGHTS RESERVED.</p>
  </div>
</footer>

</body>
</html>