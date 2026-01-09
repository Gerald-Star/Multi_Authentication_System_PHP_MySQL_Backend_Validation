<?php
// Start the session
session_start();


$authenticated = false; // Variable to track authentication status

// Include database connection


// Check if user is logged in


?>



<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Best Store</title>
  <link rel="icon" type="images/logo.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

  <nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="/index.php">
        <img src="images/logo.png" alt="Logo" width="30" height="24" class="d-inline-block align-top">
        Best Store</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link text-dark" href="/index.php">Home</a>
          </li>
        </ul>

        <!--Set the authentication status-->
        <?php if ($authenticated): ?>


        <!--Admin Nav-->
        <ul class="navbar-nav">

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Admin
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/profile.php">Profile</a></li>

              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="/logout.php">Logout</a></li>
            </ul>
          </li>
        </ul>

        <?php else: ?>

        <!--Guest Nav-->

        <ul class="navbar-nav">

          <li class="nav-item">
            <a class="btn btn-outline-primary me-2" href="/register.php">Register</a>
          </li>

          <li class="nav-item">
            <a class="btn btn-primary" href="/login.php">Login</a>
          </li>
        </ul>

        <?php endif; ?>
        <!---end of authentication check--->

      </div>
    </div>
  </nav>