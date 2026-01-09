<?php 
include 'layout/header.php';

$firstname = "";
$lastname = "";
$address = "";
$email = "";
$errors = [
    'firstname' => '',
    'lastname' => '',
    'address' => '',
    'email' => '',
    'password' => '',
    'confirm_password' => ''
];


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $address = trim($_POST['address']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validate form data
    if (empty($firstname)) {
        $errors['firstname'] = "First name is required.";
    }

    if (empty($lastname)) {
        $errors['lastname'] = "Last name is required.";
    }

    if (empty($address)) {
        $errors['address'] = "Address is required.";
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "A valid email is required.";
    }

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    }

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    // If no errors, proceed with registration logic (e.g., save to database)
    if (!array_filter($errors)) {
        // Registration logic here

        // Redirect to login page or profile page after successful registration
        header("Location: /login.php");
        exit();
    }
}



?>


<div class="container py-5">
  <div class="row">
    <div class="col-lg-6 mx-auto border shadow p-4">
      <h1>Register</h1>
      <form method="post" novalidate>
        <div class="mb-3">
          <label for="firstname" class="form-label">First Name*</label>
          <input type="text" class="form-control" id="firstname" name="firstname"
            value="<?= htmlspecialchars($firstname ?? '') ?>">
          <span class="text-danger"><?=$errors['firstname'] ?></span>

        </div>

        <div class="mb-3">
          <label for="lastname" class="form-label">Last Name*</label>
          <input type="text" class="form-control" id="lastname" name="lastname"
            value="<?= htmlspecialchars($lastname ?? '') ?>">
          <span class="text-danger"><?=$errors['lastname'] ?></span>
        </div>


        <div class="mb-3">
          <label for="address" class="form-label">Address*</label>
          <input type="text" class="form-control" id="address" name="address" value="<?=$address ?>">
          <span class="text-danger"><?=$errors['address'] ?></span>
        </div>


        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control" id="email" name="email"
            value="<?= htmlspecialchars($email ?? '') ?>">
          <span class="text-danger"><?=$errors['email'] ?></span>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password*</label>
          <input type="password" class="form-control" id="password" name="password"
            value="<?= htmlspecialchars($password ?? '') ?>">
          <span class="text-danger"><?=$errors['password'] ?></span>
        </div>

        <div class="mb-3">
          <label for="confirm_password" class="form-label"> Confirm Password*</label>
          <input type="password" class="form-control" id="confirm_password" name="confirm_password"
            value="<?= htmlspecialchars($confirm_password ?? '') ?>">
          <span class="text-danger"><?=$errors['confirm_password'] ?></span>

        </div>


        <div class="row mb-3">
          <div class="offset-sm-4 col-sm-2 d-grid">
            <button type="submit" class="btn btn-primary">Register</button>

          </div>


          <div class="col-sm-2 d-grid">
            <a href="/index.php" class="btn btn-outline-primary">Cancel</a>

          </div>

        </div>




      </form>
    </div>
  </div>
</div>


<br>


<?php include 'layout/footer.php'; ?>