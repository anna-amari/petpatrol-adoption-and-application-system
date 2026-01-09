<?php
include "db.php";
session_start();

// Step 1: Check if pet_id is provided
if (!isset($_GET['id'])) {
    die("Pet ID is missing.");
}

$pet_id = $_GET['id'];

// Step 2: Prepare and run the query safely
$stmt = $conn->prepare("SELECT * FROM pets WHERE pet_id = ?");
$stmt->bind_param("i", $pet_id);
$stmt->execute();
$result = $stmt->get_result();

// Step 3: Check if pet exists
if ($result->num_rows === 0) {
    die("No pet found with this ID.");
}

$pet = $result->fetch_assoc(); // Now $pet is defined and ready
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pawfect Home | Pet Adoption</title>
  <link rel="stylesheet" href="style.css" />
  <style>
.pet-detail-container {
  max-width: 1000px;
  margin: 40px auto;
  background: #fff8e7;
  padding: 30px;
  border-radius: 18px;
  box-shadow: 0 4px 25px rgba(0, 0, 0, 0.1);
  display: flex;
  flex-direction: row; /* Ensures image comes first */
  gap: 40px;
  align-items: flex-start;
}

.pet-detail-container img {
  flex: 1 1 300px;
  max-width: 320px;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  object-fit: cover;
}

.pet-info {
  flex: 2 1 700px;
}

.pet-info h2 {
  font-size: 2.5rem;
  margin-bottom: 5px;
  color: #333;
}

.pet-info p {
  margin: 10px 0;
  font-size: 1.1rem;
  line-height: 1.5;
}

.btn {
  display: inline-block;
  margin-top: 25px;
  background-color: #ff7e5f;
  color: white;
  padding: 12px 24px;
  border: none;
  border-radius: 10px;
  font-size: 1.1rem;
  font-weight: bold;
  cursor: pointer;
  text-decoration: none;
  text-align: center;
  transition: background-color 0.3s ease;
}

.btn:hover {
  background-color: #eb6a4f;
}

@media (max-width: 768px) {
  .pet-detail-container {
    flex-direction: column;
    text-align: center;
  }

  .pet-detail-container img {
    margin: 0 auto 20px;
  }
}

  </style>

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


  <div class="pet-detail-container">
  <img src="<?= htmlspecialchars($pet['image_path']) ?>" alt="<?= htmlspecialchars($pet['name']) ?>">

  <div class="pet-info">
    <h2>🐾 <?= htmlspecialchars($pet['name']) ?></h2>
    <p><strong>Species:</strong> <?= htmlspecialchars($pet['species']) ?></p>
    <p><strong>Health Condition:</strong> <?= htmlspecialchars($pet['health_condition']) ?></p>
    <p><strong>Vaccination History:</strong> <?= nl2br(htmlspecialchars($pet['vaccination_history'])) ?></p>
    <p><strong>Behavior Notes:</strong> <?= nl2br(htmlspecialchars($pet['behavior_notes'])) ?></p>
    <p><strong>Adoption Requirements:</strong> <?= nl2br(htmlspecialchars($pet['adoption_requirements'])) ?></p>
    <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($pet['description'])) ?></p>

    <a href="terms.php?pet_id=<?= $pet['pet_id'] ?>" class="btn">Apply to Adopt 💌</a>
<a href="petlist.php" class="btn" style="background-color:#ccc; color:#333;">⬅ Back to Browse</a>

  </div>
</div>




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
