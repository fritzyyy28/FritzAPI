<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Generate Dog | HTTP Dog Gallery</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body>
  <?php include 'navbar.php'; ?>

  <section class="content generate">
    <div class="card">
      <h1>Generate Your HTTP Dog 🐾</h1>
      <p>Enter an HTTP code (e.g. 200, 404, 500)</p>

      <div class="input-group">
        <input type="number" id="codeInput" placeholder="Enter HTTP Code...">
        <button onclick="generateDog()">Generate</button>
      </div>

      <div id="dogResult" class="dog-display"></div>
    </div>
  </section>

  <footer>
    <p>© 2025 HTTP Dog Gallery</p>
  </footer>
</body>
</html>
