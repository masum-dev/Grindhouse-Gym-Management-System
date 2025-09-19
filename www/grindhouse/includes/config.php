<?php
// Database credentials from environment variables
$DB_SERVER   = getenv('DB_HOST');
$DB_USERNAME = getenv('DB_USER');
$DB_PASSWORD = getenv('DB_PASS');
$DB_NAME     = getenv('DB_NAME');

// Attempt to connect to MySQL database
$link = mysqli_connect($DB_SERVER, $DB_USERNAME, $DB_PASSWORD, $DB_NAME);

// Check connection
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>