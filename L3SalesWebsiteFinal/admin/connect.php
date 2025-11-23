<?php

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'finnwilson');
define('DB_USERNAME', 'finnwilson');
define('DB_PASSWORD', 'ftWm2TD2DQZq57');

// Create database connection
$con = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if(!$con){
    die("Something went wrong:");
}

?>
