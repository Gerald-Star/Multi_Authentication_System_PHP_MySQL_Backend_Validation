<?php 

// session_start(); removed because it is already included in header.php


require_once 'config/db.php'; // safe inclusion
include 'layout/header.php';


//* Check if user is authenticated


if(isset($_SESSION['email'])) {
  header("location:/REG_AUTH/profile.php");
  exit();
}

$firstname = "";
$lastname = "";
$address = "";
$phone = "";
$email = "";
$errors = [
    'firstname' => '',
    'lastname' => '',
    'address' => '',
    'phone' => '',
    'email' => '',
    'password' => '',
    'confirm_password' => ''
];


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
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

    /***********Validate Phone number */
    // Regexp for phone number validation (example: 10 digits)
    // Optional space or sh operator could be added based on requirements
    $phone = trim($_POST['phone'] ?? '');
    $phone = preg_replace('/\D+/', '', $phone);

if (empty($phone)) {
    $errors['phone'] = "Phone number is required.";
} elseif (!preg_match('/^[0-9]{10,15}$/', $phone)) {
    $errors['phone'] = "Phone number must be 10–15 digits.";
}


    
    /***********Validate Email */

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "A valid email is required.";
    }

/**** Check if email already exists using pdo
    include 'config/db.php';
    $pdo = getDatabaseConnection();
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);

    if ($stmt->fetchColumn() > 0) {
        $errors['email'] = "Email is already registered.";
    }
**/

    /* Check email exist using mysqli */
  
     $dbConnection = getDatabaseConnection();
     
     //* Check if email already exists using SQL Select
     $stmt = $dbConnection->prepare("SELECT id FROM users WHERE email = ?");
     
    //* Bind parameters and execute
     $stmt->bind_param("s", $email);
     $stmt->execute();
    
    $stmt->store_result(); // Needed for num_rows

    if ($stmt->num_rows > 0) {
        $errors['email'] = "Email is already registered.";
    }

    //* Close the statement and connection
    $stmt->close();
    $dbConnection->close();

    
    /***********Validate Password */

    if (empty($password)) {
        $errors['password'] = "Password is required.";
    }

    /***********Confirm Password */

    if ($password !== $confirm_password) {
        $errors['confirm_password'] = "Passwords do not match.";
    }

    //! If no errors, proceed with registration logic (e.g., save to database)
    /**if (!array_filter($errors)) {
        // Registration logic here

        // Redirect to login page or profile page after successful registration
        header("Location: /index.php");
        exit();
    }
        **/


    //* Once all validation is done without errors, create the user account.
if(!array_filter($errors)) {
    //* Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    //* Insert user into database
   
    $dbConnection = getDatabaseConnection();

    //* Prepare and execute the prepared statement to avoid SQL injection
    $stmt = $dbConnection->prepare(
  "INSERT INTO users (first_name, last_name, address, phone, email, password)
   VALUES (?, ?, ?, ?, ?, ?)"
);

if (!$stmt) {
    die("Prepare failed: " . $dbConnection->error);
}

 //* Bind parameters and execute the prepared statement as parameters

$stmt->bind_param(
  "ssssss",
  $firstname,
  $lastname,
  $address,
  $phone,
  $email,
  $hashed_password
);

if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
}
   
    
    //* Close the statement and connection

    $insert_id = $stmt->insert_id;
    $stmt->close();
    $dbConnection->close();



    //* Set a success message in session (optional)
    //*$_SESSION['success_message'] = "Registration successful! You can now log in.";


    //* Save a session data
    $_SESSION['user_id'] = $insert_id;
    $_SESSION['firstname'] = $firstname;
    $_SESSION['lastname'] = $lastname;
    $_SESSION['email'] = $email;
    $_SESSION['phone'] = $phone;
    $_SESSION['address'] = $address;
    

    // Redirect to home page or profile page after successful registration
    header("Location:/REG_AUTH/profile.php");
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
          <label for="phone" class="form-label">Phone*</label>
          <input type="text" class="form-control" id="phone" name="phone" value="<?=$phone ?>">
          <span class="text-danger"><?=$errors['phone'] ?></span>
        </div>


        <div class="mb-3">
          <label for="email" class="form-label">Email</label>



          <input type="email" class="form-control" id="email" name="email"
            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">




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
            <button type="submit" class="btn btn-primary"> Register</button>

          </div>


          <div class="col-sm-2 d-grid">
            <a href="/REG_AUTH/index.php" class="btn btn-outline-primary">Cancel</a>

          </div>

        </div>




      </form>
    </div>
  </div>
</div>


<br>


<?php include 'layout/footer.php'; ?>