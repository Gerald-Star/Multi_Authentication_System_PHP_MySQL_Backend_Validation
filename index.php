<?php
// Start the session
//session_start();


//$authenticated = false; // Variable to track authentication status

// Include database connection


// Check if user is logged in

 include 'layout/header.php';


?>


<!-----Hero Section------>

<div class="container-fluid p-0">
  <div class="d-flex align-items-center" style="
      min-height: 70vh;
      background: url('images/hero-section.jpg') center/cover no-repeat;
    ">
    <div class="container text-white">
      <h1 class="display-2">Welcome to Best Store</h1>
      <p class="lead">Your one-stop shop for all your needs!</p>

      <a href="#" class="btn btn-primary btn-lg me-3">Shop Now</a>
      <a href="#" class="btn btn-outline-light btn-lg">Learn More</a>
    </div>
  </div>
</div>

<?php include 'layout/footer.php'; ?>