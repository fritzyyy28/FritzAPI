<?php
session_start();

// Form submission handling
$success_msg = '';
$error_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $secret = '6Ld1YPgrAAAAAJsX1Ww0X8KWEzFQviy1GVtFXEOf'; // Replace with your secret key
    $response = $_POST['g-recaptcha-response'];
    $remoteip = $_SERVER['REMOTE_ADDR'];

    // Verify reCAPTCHA with Google
    $verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$response&remoteip=$remoteip");
    $captcha_success = json_decode($verify);

    if ($captcha_success->success) {
        $name = htmlspecialchars($_POST['name']);
        $success_msg = "Thanks, $name! We'll bark back soon 🐶";
        // Here you can add email sending or database saving
    } else {
        $error_msg = "reCAPTCHA verification failed. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact | HTTP Dog Gallery</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <?php include 'navbar.php'; ?>

  <section class="content">
    <div class="card contact-card">
      <h1>Contact Us 📬</h1>
      <p>Have suggestions or feedback? Send us a message!</p>

      <?php if($success_msg) echo "<p class='success'>$success_msg</p>"; ?>
      <?php if($error_msg) echo "<p class='error'>$error_msg</p>"; ?>

      <form method="POST" class="contact-form">
        <input type="text" name="name" placeholder="Your name" required>
        <input type="email" name="email" placeholder="Your email" required>
        <textarea name="message" placeholder="Your message..." required></textarea>

        <!-- Google reCAPTCHA -->
        <div class="g-recaptcha" data-sitekey="6Ld1YPgrAAAAAK6iUqptZ9LBcAbb-BARKoZNDuZa"></div>

        <button type="submit">Send Message</button>
      </form>

      <div class="social-links">
        <h2>Follow Us</h2>
        <div class="icons">
          <a href="https://facebook.com" target="_blank" class="facebook"><i class="fab fa-facebook-f"></i></a>
          <a href="https://instagram.com" target="_blank" class="instagram"><i class="fab fa-instagram"></i></a>
          <a href="https://twitter.com" target="_blank" class="twitter"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <p>© 2025 HTTP Dog Gallery</p>
  </footer>

  <!-- Include Google reCAPTCHA API -->
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
</body>
</html>

