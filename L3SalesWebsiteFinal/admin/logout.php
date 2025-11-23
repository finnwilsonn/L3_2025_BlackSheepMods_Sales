<?php

// logs user out, clears session and redirects to home page
session_start();
session_unset();
session_destroy();
header("Location: ../content/home.php");
exit();

?>