<?php 


//* Start the session
//session_start();
require_once __DIR__ . '/init.php';

// Unset all of the session variables
//$_SESSION = array();

session_unset();   // clear all session variables

//* Destroy all session data to log out the user
//session_unset(); // Unset all session variables
session_destroy(); // Destroy the session



//* Redirect to the login page after logout
/* Redirect to register page */
header("Location: /REG_AUTH/register.php");
exit;


?>