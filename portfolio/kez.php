<?php
// --- DATABASE CONFIGURATION ---
$db_host = 'localhost'; // Usually 'localhost'
$db_user = 'root';      // Your database username
$db_pass = '';          // Your database password
$db_name = 'portfolio_db';// The database name from Part 1

// --- FORM PROCESSING LOGIC ---
$status_message = '';
$message_class = '';

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Create database connection
    $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Get form data and prevent basic XSS
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Use prepared statements to prevent SQL injection
    $sql = "INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        // Bind variables to the prepared statement as parameters
        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $message);

        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            $status_message = "Thank you! Your message has been sent successfully.";
            $message_class = 'success';
        } else {
            $status_message = "Oops! Something went wrong. Please try again later.";
            $message_class = 'error';
        }

        // Close statement
        mysqli_stmt_close($stmt);
    } else {
         $status_message = "Oops! Something went wrong preparing the statement.";
         $message_class = 'error';
    }

    // Close connection
    mysqli_close($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Ayah Mandado | Portfolio</title>
    <link rel="stylesheet" href="kez.css" />
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Inter:wght@400;600&display=swap" rel="stylesheet">
  
</head>
<body>
  <script>
    function toggleMenu() {
      const nav = document.getElementById('navbar');
      nav.classList.toggle('active');
    }

    function openModal(src) {
      const modal = document.getElementById("imageModal");
      const modalImg = document.getElementById("modalImg");
      modal.style.display = "block";
      modalImg.src = src;
    }

    function closeModal() {
      document.getElementById("imageModal").style.display = "none";
    }
  </script>

  <header>
    <div class="logo">ADS</div>
    <div class="header-right">
      <div class="menu-toggle" onclick="toggleMenu()">☰</div>
      <nav id="navbar">
        <ul>
          <li><a href="#home">Home</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#education">Education</a></li>
          <li><a href="#skills">Skills</a></li>
          <li><a href="#projects">Projects</a></li>
          <li><a href="#gallery">Gallery</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <section id="home" class="hero">
    <img src="download.jpg" alt="Ayah's Photo" />
    <h2>Hello, I'm Keziah Mandado 🌸</h2>
    <p>Learning AI isn't just about algorithms—it's about understanding how technology can think with us, not for us.</p>
    <a href="#projects" class="btn">See My Work</a>
  </section>

    <section id="about" class="section">
    <div class="card">
      <h2>About Me</h2>
      <p>I'm currently studying Information Technology at PHINMA Iloilo. I specialize in layout customization, visual design, and backend exploration with Python, Java, and more...</p>
    </div>
  </section>

  <section id="education" class="section">
    <div class="card">
      <h2>Education & Achievements</h2>
      <h3>🎓 Education</h3>
      <p><strong>General Academic Strand</strong><br>
      Bancal National High School<br>
      Graduated: 2019 - 2020</p>
      <p><strong>Bachelor in Information Technology</strong><br>
      PHINMA University of Iloilo<br>
      Expected Graduation: 2027</p>
      <br>
      <h3>🏅 Achievements</h3>
      <ul class="skills-list">
        <li>Participated in CITE Week event, showcasing teamwork and creativity</li>
        <li>Built a Python backend project system with basic server and data handling</li>
      </ul>
    </div>
  </section>

  <section id="skills" class="section">
    <div class="card">
      <h2>Skills</h2>
      <ul class="skills-list">
        <li>HTML & CSS</li>
        <li>Responsive Design</li>
        <li>Coding in Python and Java</li>
        <li>Setting up simple Python backends</li>
        <li>Collaborating in group projects</li>
      </ul>
    </div>
  </section>

  <section id="projects" class="section">
    <div class="card">
      <h2>Projects</h2>
      <div class="project-grid">
        <div class="project-card">
          <h3>Inventory Management System</h3>
          <p>Simple HTML and CSS with Python backend</p>
        </div>
        <div class="project-card">
          <h3>Landing Page</h3>
          <p>Using PHP in login and sign up</p>
        </div>
        <div class="project-card">
          <h3>E-commerce Website</h3>
          <p>Simple and easy HTML and CSS structured</p>
        </div>
        <div class="project-card">
          <h3>Calculator</h3>
          <p>HTML and CSS structured using onclick and appendToDisplay element</p>
        </div>
        <div class="project-card">
          <h3>Movie Simple Website</h3>
          <p>Simple and easy HTML and CSS structured</p>
        </div>
      </div>
    </div>
  </section>

  <section id="gallery" class="section">
    <div class="card">
      <h2>Project Gallery</h2>
      <div class="gallery-grid">
        <img src="flowershop.png" alt="Project 1 Screenshot" onclick="openModal(this.src)" />
        <img src="movie.png" alt="Project 2 Screenshot" onclick="openModal(this.src)" />
        <img src="calcu.png" alt="Project 3 Screenshot" onclick="openModal(this.src)" />
        <img src="gale.png" alt="Project 4 Screenshot" onclick="openModal(this.src)" />
      </div>
    </div>
  </section>

  <section id="contact" class="section">
    <div class="card">
      <h2>Contact Me</h2>
      <p>Have a question or want to work together? Send me a message!</p>

      <?php if (!empty($status_message)): ?>
        <div class="status-message <?php echo $message_class; ?>">
            <?php echo $status_message; ?>
        </div>
      <?php endif; ?>

      <form action="#contact" method="post" class="contact-form">
        <div class="form-group">
          <label for="name">Name</label>
          <input type="text" id="name" name="name" required>
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" required>
        </div>
        <div class="form-group">
          <label for="message">Message</label>
          <textarea id="message" name="message" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn">Send Message</button>
      </form>

      <p style="text-align:center; margin-top:2rem;">Or find me on <a href="https://www.facebook.com/ze.ah.12935" target="_blank">Facebook</a></p>
    </div>
  </section>
  <div id="imageModal" class="modal">
    <span class="close" onclick="closeModal()">← Back</span>
    <img class="modal-content" id="modalImg" />
  </div>

  <footer>
    <p>&copy; 2025 Keziah Mandado. Crafted with 💜 and curiosity. Portfolio project for Advance database system.</p>
  </footer>
</body>
</html>