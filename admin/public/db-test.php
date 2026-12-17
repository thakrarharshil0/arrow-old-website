
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

mysqli_report(MYSQLI_REPORT_OFF);

$host = "localhost";
$db   = "u778950420_arrow_website";
$user = "u778950420_arrow_website";
$pass = "Arrow9192";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_errno) {
    die("FAILED: " . $conn->connect_error);
}

echo "SUCCESS! DATABASE CONNECTED.";

?>
