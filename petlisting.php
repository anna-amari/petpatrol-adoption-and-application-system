<?php
include "db.php";

// Updated SQL with JOIN to get category name
$sql = "
    SELECT pets.*, pet_categories.category_name 
    FROM pets 
    LEFT JOIN pet_categories ON pets.category_id = pet_categories.category_id 
    WHERE pet_status = 'available'
";
$result = mysqli_query($conn, $sql);

// Get distinct species for filter buttons
$speciesQuery = mysqli_query($conn, "SELECT DISTINCT species FROM pets WHERE pet_status = 'available'");
$speciesList = [];

while ($row = mysqli_fetch_assoc($speciesQuery)) {
    $speciesList[] = $row['species'];
}
sort($speciesList); // Optional: sort species alphabetically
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
      🐾 Pet Patrol <span>| Where every pet finds a family</span>
    </div>

    <nav class="dropdown-nav">
      <button class="menu-toggle">☰ Menu</button>
      <ul class="dropdown-menu">
        <li><a href="index.html">Home</a></li>
        <li><a href="about.php">About Us</a></li>
        <li><a href="policies.php">Adoption Policies</a></li>
        <li><a href="petlisting.php">Available Pets</a></li>
        <li><a href="developer.php">Developer</a></li>
        <li><a href="services.php">Services</a></li>
        <li><a href="register.php">Register</a></li>
      </ul>
    </nav>
  </div>
</header>

<section class="available-pets-section">
  <h2 class="section-heading" style="text-align: center;">Available Pets</h2>
  <p class="section-subheading" style="text-align: center;">Meet the lovable companions currently up for adoption. Filter by species and find your perfect match!</p>

  <!-- Filter Buttons -->
  <div class="filter-buttons">
    <button class="filter-btn active" onclick="filterPets('all', this)">All</button>
    <?php foreach ($speciesList as $species): ?>
      <button class="filter-btn" onclick="filterPets('<?= htmlspecialchars($species); ?>', this)">
        <?= htmlspecialchars($species); ?>s
      </button>
    <?php endforeach; ?>
  </div>

  <!-- Pets Grid -->
  <div class="pets-grid">
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
      <div class="pet-card" data-species="<?= htmlspecialchars($row['species']) ?>">
        <img 
          src="<?= !empty($row['image_path']) ? htmlspecialchars($row['image_path']) : 'images/default_pet.png' ?>" 
          alt="<?= htmlspecialchars($row['name']) ?>" 
          class="pet-photo"
        >
        <div class="pet-info">
          <h3><?= htmlspecialchars($row['name']) ?></h3>
          <p><strong>Species:</strong> <?= htmlspecialchars($row['species']) ?></p>
          <p><strong>Breed:</strong> <?= htmlspecialchars($row['category_name']) ?></p>
          <p><strong>Age:</strong> <?= isset($row['age']) ? htmlspecialchars($row['age']) . " year(s)" : "Unknown" ?></p>
          <button class="cta-btn" onclick="location.href='login.php'">Login to Apply</button>
        </div>
      </div>
    <?php } ?>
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

<script>
  function filterPets(species, btn) {
    const allCards = document.querySelectorAll('.pet-card');
    allCards.forEach(card => {
      const petSpecies = card.getAttribute('data-species');
      if (species === 'all' || petSpecies === species) {
        card.style.display = 'block';
      } else {
        card.style.display = 'none';
      }
    });

    // Active button UI
    document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  }

  // Dropdown nav toggle
  const toggleBtn = document.querySelector('.menu-toggle');
  const dropdownNav = document.querySelector('.dropdown-nav');

  toggleBtn.addEventListener('click', () => {
    dropdownNav.classList.toggle('active');
  });
</script>

</body>
</html>
