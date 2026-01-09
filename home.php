<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}
$username = $_SESSION['username']; // assuming you store user's name in session

// Display pet delete notification
if (!empty($_SESSION['pet_deleted_users']) && in_array($user_id, $_SESSION['pet_deleted_users'])) {
    echo '
    <div class="popup-notification">
        The pet you applied for was removed by the admin.
        <button onclick="this.parentElement.style.display=\'none\'">✖</button>
    </div>';
    
    // Remove user from session list
    $_SESSION['pet_deleted_users'] = array_diff($_SESSION['pet_deleted_users'], [$user_id]);
    if (empty($_SESSION['pet_deleted_users'])) {
        unset($_SESSION['pet_deleted_users']);
    }
}

// General flash message
if (!empty($_SESSION['flash_message'])) {
    echo '
    <div class="popup-notification">
        ' . htmlspecialchars($_SESSION['flash_message']) . '
        <button onclick="this.parentElement.style.display=\'none\'">✖</button>
    </div>';
    unset($_SESSION['flash_message']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pawfect Home | Pet Adoption</title>
  <link rel="stylesheet" href="style.css" />
  <style>
.popup-notification {
  background-color: #ffe094;
  color: #333;
  border-left: 5px solid #e1a800;
  padding: 16px;
  margin: 20px;
  border-radius: 8px;
  position: relative;
  font-size: 16px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
  animation: fadeIn 0.4s ease-in-out;
}

.popup-notification button {
  position: absolute;
  top: 10px;
  right: 12px;
  background: none;
  border: none;
  font-size: 18px;
  cursor: pointer;
  color: #555;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-8px); }
  to { opacity: 1; transform: translateY(0); }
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

  <main>
    <section class="hero-section">
      <div class="section-content">
        <div class="hero-details">
          <h2 class="title" style="color: white;">ALL LIVES MATTER</h2>
          <h3 class="subtitle"style="color: white;">A variety of lovely pets that need your care and affection</h3>
          <p class="description"style="color: white;">Be the hero they’ve been waiting for. Your future best friend is just one step away.</p>
          <div class="buttons">
            <button class="button adoptpet" onclick="location.href='petlist.php'">View Pets</button>
          </div>
        </div>
        <div class="hero-image-wrapper">
            <img src="images/landingpage.jpg" alt="Hero Image" class="hero-image">
        </div>
      </div>
    </section>

  <section class="pet-hero-stories">
        <h2 class="story-title">Heroic Pets & Their Inspiring Stories</h2>
        <div class="story-container">
            <div class="story-item">
                <img src="images/kabang (1).jpg" alt="Brave Dog">
                <h3>Kabang – The Snoutless Dog Hero of Zamboanga</h3>
                <p> In 2011, Kabang jumped in front of a motorcycle to save two young girls, resulting in the loss of her upper snout. She survived, became a global symbol of bravery, and even received medical care in the U.S. funded by international donations.</p>
            </div>
            <div class="story-item">
                <img src="images/sergio.jpg" alt="Dog">
                <h3>  Sergio – Military Dog Hero</h3>
                <p>A Belgian Malinois serving with the Philippine Army, Sergio sniffed out IEDs and protected troops during operations. He saved countless lives and was honored with a military burial.</p>
            </div>
            <div class="story-item">
                <img src="images/shadowdog.jfif" alt="dog">
                <h3> Dog “Shadow” – Rescuer Dog in Yolanda </h3>
                <p>Shadow, a volunteer dog, helped sniff survivors and bodies during the aftermath of Typhoon Yolanda in 2013.</p>
            </div>
            <div class="story-item">
                <img src="images/tisay.jfif" alt="Mother Cat">
                <h3>Tisay the Cat – House Fire Alarm</h3>
                <p> In Quezon City, Tisay meowed loudly and persistently during a house fire in 2022, waking her family just in time to escape. The family credits her for saving their lives.   </div>
        </div>
    </section>
    <section class="how-to-adopt">
        <h2 class="adopt-title">How to Adopt a Pet</h2>
        <div class="adopt-container">
            <div class="adopt-step">
                <img src="images/search (1).png" alt="Search Icon">
                <h3>1. Find Your Pet</h3>
                <p>Browse our list of adorable pets looking for a loving home.</p>
            </div>
            <div class="adopt-step">
                <img src="images/form.png" alt="Form Icon">
                <h3>2. Submit an Application</h3>
                <p>Fill out an easy adoption form and tell us about yourself.</p>
            </div>
            <div class="adopt-step">
                <img src="images/home (1).png" alt="Home Icon">
                <h3>3. Welcome Home</h3>
                <p>Once approved, bring your new best friend home with love.</p>
            </div>
        </div>
    </section>
    
<section class="about-section">
    <h2>About Us</h2>
    <div class="image-gallery">
      <img src="images/doglovinghuman.jpg" alt="Animal 1">
      <img src="images/petinhealthcare.jpg" alt="Animal 3">
    </div>

    <div class="about-horizontal-wrapper">
        <div class="about-card">
            <h3>Our Mission</h3>
            <p class="about-description">
                This system is created with love and dedication by three girls from the Bachelor of Science in Information Technology program. Their mission is to build a user-friendly and compassionate platform that makes pet adoption easier, more transparent, and filled with joy.
                <br><br>
        </div>
        <div class="about-card">
            <h3>Our Vision</h3>
            <p class="about-description">
                🌿 <b> Every Life Matters: Pet Adoption and Application System</b> 🌿 is designed to connect loving adopters with pets in need. We believe in a world where every pet finds love, and every adopter finds a lifelong companion. 💛🐾
              </p>
        </div>
        <div class="about-card">
            <h3>Organization History</h3>
            <p class="about-description">
                The idea was born from a deep passion for animals and the desire to create a digital bridge between rescue shelters and caring adopters. From a simple college project to a heart-driven mission, the platform now supports shelters in streamlining adoptions and donations.
              </p>
        </div>
        <div class="about-card">
            <h3>PonyoSosuke Foundation</h3>
            <p class="about-description">
                Located in <b>Camarines Sur</b>, the <b>PonyoSosuke Adoption Center</b> is a beacon of hope for maltreated, abused, and stray animals. Inspired by the Ghibli animation "Ponyo", our foundation believes in transformation, healing, and love for all beings.
          <br><br>
        </div>
        <div class="about-card">
            <h3>>></h3>
            <p class="about-description">
          We rescue, rehabilitate, and rehome animals, giving them a chance at the life they deserve. With compassion as our core, we provide medical care, shelter, and emotional support until they find their forever homes.
        </p>
        </div>
        <div class="about-card">
            <h3>Why Pet Adoption Matters</h3>
            <p class="about-description">
                These innocent souls may not speak our language, but in their eyes and soft whispers, they express the desire to be loved. Adoption not only saves lives—it brings unmatched companionship into yours. 
                <br><br>
        </div>
        <div class="about-card">
            <h3>>></h3>
            <p class="about-description">
                We aim to educate future pet owners, help match pets to the right homes, and make adoption more accessible through technology. Together, we create a world where every tail wags with happiness and every paw finds a home.
              </p>
        </div>
    </div>
</section>

<section class="adoption-policies">
    <h2 class="policies-title">Adoption Policies</h2>
    <div class="policy-container">
        <div class="policy-box">
            <h3>Eligibility</h3>
            <p>Applicants must be at least 18 years old and must reside in areas where our adoption services are available.</p>
        </div>
        <div class="policy-box">
            <h3>Requirements</h3>
            <p>We may conduct home checks to ensure a safe environment. Adoption fees may apply depending on the animal's needs.</p>
        </div>
        <div class="policy-box">
            <h3>Terms & Conditions</h3>
            <p>All adopters must agree to our terms and conditions, ensuring responsible care and lifelong commitment to the adopted pet.</p>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
    <h2>Frequently Asked Questions</h2>

    <?php
    $faqs = [
        [
            "question" => "Can a pet have multiple adopters?",
            "answer" => "No, a pet can only have one adopter at a time. Once a pet is adopted, it is no longer available for adoption.",
            "image" => "images/oneperson.png"
        ],
        [
            "question" => "Can I adopt multiple pets?",
            "answer" => "Yes, but each pet requires a separate application to ensure the best match for both pet and adopter.",
            "image" => "images/PetsTogether.png"
        ],
        [
            "question" => "Do I need to register before applying for adoption?",
            "answer" => "Yes, only registered users can submit adoption applications and schedule appointments.",
            "image" => "images/Register.png"
        ],
        [
            "question" => "Can I make a donation?",
            "answer" => "Yes, any registered user can make a donation. However, donations are non-refundable.",
            "image" => "images/DonationBox.png"
        ],
        [
            "question" => "How are pets categorized?",
            "answer" => "Each pet is assigned a unique ID and categorized by species, breed, age, and health condition.",
            "image" => "images/PetTags.png"
        ],
        [
            "question" => "How is adoption status updated?",
            "answer" => "Adoption statuses (available, pending, adopted) are updated in real-time by the shelter staff.",
            "image" => "images/StatusUpdate.png"
        ],
        [
            "question" => "Who can manage pet listings and applications?",
            "answer" => "Shelter staff have administrative access to manage pet listings, review applications, and schedule adoption appointments.",
            "image" => "images/AdminAccess.png"
        ],
        [
            "question" => "Are terms and conditions required for adoption?",
            "answer" => "Yes, all users must agree to the terms and conditions before submitting an adoption application.",
            "image" => "images/Agreement.png"
        ],
        [
            "question" => "Can my application be rejected?",
            "answer" => "Yes, the shelter staff can reject an application if the adopter does not meet the adoption requirements.",
            "image" => "images/Rejected.png"
        ],
        [
            "question" => "Who can update pet profiles and process donations?",
            "answer" => "Only authorized shelter staff can update pet profiles, manage applications, and process donations.",
            "image" => "images/admin.png"
        ]
    ];

    foreach ($faqs as $faq): ?>
        <div class="faq">
            <img src="<?= $faq['image'] ?>" alt="FAQ Image">
            <div class="faq-content">
                <h3 onclick="toggleFaq(this)"><?= htmlspecialchars($faq['question']) ?></h3>
                <p><?= nl2br(htmlspecialchars($faq['answer'])) ?></p>
            </div>
        </div>
    <?php endforeach; ?>
</section>

    
  <section class="services-section">
  <h2 class="section-heading">Our Services</h2>
  <p class="section-subheading"><b>At Pet Patrol, we are dedicated to supporting every step of your journey with your new companion.</p>
  <p class="section-subheading">Below are the services we offer to ensure the well-being of both pets and adopters.</p>

  <div class="services-container">
    <div class="service-item">
      <h3>Veterinary Care</h3>
      <p>We provide initial veterinary checks and vaccinations for all adoptable pets. Ongoing partnerships with local clinics ensure your pet receives the medical attention they deserve.</p>
    </div>

    <div class="service-item">
      <h3>Training & Pet Education</h3>
      <p>New pet owners can access basic training guides and resources to help integrate their furry friends into their new homes. We also offer behavioral tips and best practices.</p>
    </div>

    <div class="service-item">
      <h3>Volunteer Opportunities</h3>
      <p>Join our community of animal lovers! Volunteers assist with pet care, adoption events, and community outreach programs. Your time makes a difference.</p>
    </div>

    <div class="service-item">
      <h3>Donations & Sponsorships</h3>
      <p>Support our mission by making a donation or sponsoring a pet. Contributions go directly toward food, medical care, and shelter improvements.</p>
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

<script>
    const toggleBtn = document.querySelector('.menu-toggle');
    const dropdownNav = document.querySelector('.dropdown-nav');
  
    toggleBtn.addEventListener('click', () => {
      dropdownNav.classList.toggle('active');
    });
  </script>

  <script>
    function toggleFaq(element) {
        var faq = element.parentElement.parentElement;
        faq.classList.toggle('open');
    }
</script>
  
</body>
</html>
