<?php
// Assume session and DB connection already established
include "db.php";
session_start();

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pawfect Home | Pet Adoption</title>
  <link rel="stylesheet" href="style.css" />

  </head>
  <body>
  
    <header>
      <div class="navbar">
        <div class="logo">
          <img src="images/logo.png" alt="Pet Patrol Logo" class="logo-img">
          <div class="user-greeting">
          <span>👋 Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>!</span>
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
    </header>

    <section class="donation-animals">
    <style>
      .donation-animals {
        background: #fff9e6; /* light yellow background */
        padding: 50px 20px;
        text-align: center;
      }
  
      .donation-header {
        margin-bottom: 40px;
      }
  
      .donation-header img {
        width: 50%;
        max-width: 500px;
        height: auto;
        border-radius: 20px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
      }
  
      .donation-animals-container {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 40px;
      }
  
      .donation-image {
        text-align: center;
      }
  
      .donation-image img {
        width: 200px;
        height: auto;
        border-radius: 15px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
      }
  
      .donation-image p {
        margin-top: 10px;
        font-size: 1.2rem;
        font-weight: bold;
        color: #333;
      }
  
      .animal-text {
        max-width: 400px;
        text-align: left;
      }
  
      .animal-text h2 {
        font-size: 2rem;
        color: #333;
      }
  
      .animal-text p {
        font-size: 1.1rem;
        color: #555;
        margin: 10px 0;
      }
    </style>
  
   
    <div class="donation-header">
      <img src="images/donationHeader.jpg" alt="Animals">
    </div>
  
   
    <div class="donation-animals-container">
      <div class="donation-image">
        <img src="images/donationQR.jfif" alt="Donate to Save Lives">
      
      </div>
  
      <div class="animal-text">
        <h2>Support Their Journey Home 🐾</h2>
        <p>Your donations provide food, shelter, and medical care to pets in need.  
          Every small act of kindness brings them closer to a forever family.  
          Help us make a difference today!</p>
          <p>Donate Now!</p>

      </div>
    </div>
  </section>
  
  
  
  
  
    <footer class="site-footer">
      <div class="footer-content">
          <p>Reach us at: 
              <a href="mailto:ponyososukesheltercenter@gmail.com">ponyososukesheltercenter@gmail.com</a>
          </p>
          <p>&copy; 2025 ALL RIGHTS RESERVED.</p>
      </div>
  </footer>
  
  
  </body>
  </html>