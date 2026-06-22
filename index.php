<?php
// Start session
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "e-commerce";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Database connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stancynn Online Shopping</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="Style.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }
    .hero {
      background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                  url('sajeeb.jpg') center/cover no-repeat;
      color: white;
      height: 80vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }
    .hero h1 { font-size: 3rem; font-weight: bold; }
    .hero p { font-size: 1.25rem; }
    .category-card img { height: 200px; object-fit: cover; }
    footer {
      background-color: #212529;
      color: #fff;
      padding: 40px 0;
      text-align: center;
    }
    footer a {
      color: #ffc107;
      text-decoration: none;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">STANCYNN SHOP</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navmenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a href="Product.php" class="nav-link">Products</a></li>
        <li class="nav-item"><a href="Login.php" class="nav-link">Login</a></li>
        <li class="nav-item"><a href="Register.php" class="nav-link">Register</a></li>
        <li class="nav-item"><a href="Contact_us.php" class="nav-link">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <h1>Welcome to Stancynn Online Shopping</h1>
    <p class="mt-3">Your one-stop shop for quality and affordable products.</p>
    <a href="Product.php" class="btn btn-warning btn-lg mt-4">Shop Now</a>
  </div>
</section>

<!-- Categories -->
<section class="py-5">
  <div class="container">
    <h2 class="text-center mb-4 fw-bold">Shop by Category</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card category-card shadow-sm">
          <img src="https://via.placeholder.com/400x250?text=Electronics" class="card-img-top" alt="Electronics">
          <div class="card-body text-center">
            <h5 class="card-title">Electronics</h5>
            <a href="Product.php?category=electronics" class="btn btn-outline-dark">Explore</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card category-card shadow-sm">
          <img src="https://via.placeholder.com/400x250?text=Fashion" class="card-img-top" alt="Fashion">
          <div class="card-body text-center">
            <h5 class="card-title">Fashion</h5>
            <a href="Product.php?category=fashion" class="btn btn-outline-dark">Explore</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card category-card shadow-sm">
          <img src="https://via.placeholder.com/400x250?text=Home+Appliances" class="card-img-top" alt="Home Appliances">
          <div class="card-body text-center">
            <h5 class="card-title">Home Appliances</h5>
            <a href="Product.php?category=home" class="btn btn-outline-dark">Explore</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4 fw-bold">Featured Products</h2>
    <div class="row g-4">

      <?php
      $sql = "SELECT id, name, price, image FROM products ORDER BY RAND() LIMIT 6";
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo '
          <div class="col-md-4">
            <div class="card shadow-sm h-100">
              <img src="'.$row['image'].'" class="card-img-top" alt="'.$row['name'].'" style="height:220px; object-fit:cover;">
              <div class="card-body text-center">
                <h5 class="card-title">'.htmlspecialchars($row['name']).'</h5>
                <p class="text-muted">Ksh '.number_format($row['price'], 2).'</p>
                <a href="Product.php?id='.$row['id'].'" class="btn btn-dark btn-sm">View Details</a>
              </div>
            </div>
          </div>';
        }
      } else {
        echo "<p class='text-center text-muted'>No products found.</p>";
      }
      ?>
    </div>
  </div>
</section>

<!-- Footer -->
<footer>
  <div class="container">
    <p>&copy; <?php echo date('Y'); ?> Stancynn Online Shopping | Designed with ❤️ by Stancelous</p>
    <p>
      <a href="Contact_us.php">Contact Us</a> | 
      <a href="Login.php">Login</a> | 
      <a href="Register.php">Register</a>
    </p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
