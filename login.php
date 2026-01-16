<?php 


// login.php
session_start();  // ✅ Keep this at the top for session handling
require_once __DIR__ . '/init.php';


// If already logged in → go home
require_once __DIR__ . '/config/db.php'; // safe inclusion

// * Check if user is  logged in and authenticated, if yes redirect to index.php / home page
if(isset($_SESSION['email'])) {
 header("Location: /REG_AUTH/index.php");
  exit();
}

include 'layout/header.php';

// When you click login to read the submitted data

$email = "";
$error = "";

// ✅ CLEAR email on first page load
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $email = '';
}

if($_SERVER["REQUEST_METHOD"] == 'POST'){
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';


  if(empty($email) || empty($password)) {
    $error = "Please enter both email and password.";
  }
  else {
    // Database connection
    $dbConnection = getDatabaseConnection();

    $stmt = $dbConnection->prepare("SELECT id, first_name, last_name, phone, address, password FROM users WHERE email = ?");


    // Bind variables to the parameters as parameters
    $stmt->bind_param("s", $email);


    // execute the prepared statement
    $stmt->execute();
    $stmt->store_result();


    // check that we have a matching row and bind result variables
    if ($stmt->num_rows === 1) {
      $stmt->bind_result($id, $first_name, $last_name, $phone, $address, $hashed_password);
      $stmt->fetch();

      // Verify the password and ensure hash is a string
      if (is_string($hashed_password) && password_verify($password, $hashed_password)) {
        // Password is correct, start a new session
        // Store data in session variables

        session_regenerate_id(true); // 🔐 SECURITY LINE
        
        $_SESSION['user_id'] = $id;
        $_SESSION['firstname'] = $first_name;
        $_SESSION['lastname'] = $last_name;
        $_SESSION['email'] = $email;
        $_SESSION['phone'] = $phone;
        $_SESSION['address'] = $address;


        // ✅ CLOSE DB RESOURCES
       // $stmt->close();
        //$dbConnection->close();

        // Redirect to home page
        header("Location: /REG_AUTH//index.php");
        exit();
      } else {
        // Display an error message if password is not valid
        $error = "Invalid email or password.";
      }
    } else {
      // Display an error message if email doesn't exist
      $error = "Invalid email or password.";
    }
    
  }
}



?>




<!-----Hero Section------>


<div class="container py-5">
  <div class="row">
    <div class="col-lg-6 mx-auto border shadow p-4">
      <h1 class="text-center">Login</h1>


      <!---Display a bootstrap alert the error message---->

      <?php if(!empty($error)) { ?>

      <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($error) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>

      <?php }?>


      <form method="post" action="/REG_AUTH/login.php" novalidate>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>



          <input type="email" class="form-control" id="email" name="email"
            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>


        <!---Password Visibility Toggle----->
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>

          <div class="input-group">
            <input type="password" class="form-control" id="password" name="password" autocomplete="current-password">

            <button class="btn btn-outline-secondary" type="button" id="holdPassword"
              aria-label="Show password while holding">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>




        <!---Password Visibility Toggle End----->

        <div class="row mb-3">
          <div class="col d-grid">
            <button type="submit" class="btn btn-primary">Login</button>

          </div>


          <div class="col d-grid">
            <a href="/REG_AUTH/index.php" class="btn btn-outline-primary">Cancel</a>
          </div>
        </div>

      </form>
    </div>
  </div>


</div>


<!-- -----Footer Section------>
<?php include 'layout/footer.php'; ?>


<!---End of Footer Section------>


<!-----JS Password ------>



<script>
const passwordInput = document.getElementById('password');
const holdBtn = document.getElementById('holdPassword');

if (passwordInput && holdBtn) {
  function showPassword() {
    passwordInput.type = 'text';
    holdBtn.innerHTML = '<i class="bi bi-eye-slash"></i>';
  }

  function hidePassword() {
    passwordInput.type = 'password';
    holdBtn.innerHTML = '<i class="bi bi-eye"></i>';
  }

  holdBtn.addEventListener('mousedown', showPassword);
  holdBtn.addEventListener('mouseup', hidePassword);
  holdBtn.addEventListener('mouseleave', hidePassword);
  holdBtn.addEventListener('touchstart', showPassword);
  holdBtn.addEventListener('touchend', hidePassword);
}
</script>