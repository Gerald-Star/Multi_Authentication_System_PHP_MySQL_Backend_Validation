<?php 
require_once __DIR__ . '/init.php';
require_once __DIR__ . '/layout/header.php';

if (!isset($_SESSION['email'])) {
    header("Location: /Reg_Auth/login.php");
    exit();
}
?>

<!-- Hero / Welcome Section -->
<div class="bg-primary text-white text-center py-5" style="background: linear-gradient(135deg, #6f42c1, #6610f2);">
  <h1 class="display-4">Welcome to ShopEase, <?= htmlspecialchars($_SESSION['firstname']) ?>!</h1>
  <p class="lead">Your personalized dashboard for all your shopping needs</p>
  <a href="/Reg_Auth/logout.php" class="btn btn-light btn-lg mt-3">Logout</a>
</div>

<!-- Profile Card Section -->
<div class="container py-5">
  <div class="row">
    <div class="col-md-8 mx-auto">
      <div class="card shadow-lg border-0">
        <div class="card-header bg-secondary text-white text-center">
          <h3 class="mb-0">Your Profile Information</h3>
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-sm-4"><strong>First Name:</strong></div>
            <div class="col-sm-8"><?= htmlspecialchars($_SESSION["firstname"]) ?></div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-4"><strong>Last Name:</strong></div>
            <div class="col-sm-8"><?= htmlspecialchars($_SESSION["lastname"]) ?></div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-4"><strong>Email:</strong></div>
            <div class="col-sm-8"><?= htmlspecialchars($_SESSION["email"]) ?></div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-4"><strong>Phone:</strong></div>
            <div class="col-sm-8"><?= htmlspecialchars($_SESSION["phone"]) ?></div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-4"><strong>Address:</strong></div>
            <div class="col-sm-8"><?= htmlspecialchars($_SESSION["address"]) ?></div>
          </div>
        </div>
        <div class="card-footer text-center">
          <a href="/Reg_Auth/shop.php" class="btn btn-primary">Start Shopping</a>
          <a href="/Reg_Auth/edit_profile.php" class="btn btn-outline-secondary">Edit Profile</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'layout/footer.php'; ?>