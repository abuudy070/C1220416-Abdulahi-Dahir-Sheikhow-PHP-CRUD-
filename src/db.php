<?php
$host = 'db';
$user = 'root';
$password = 'rootpassword123';
$dbname = 'item_db';

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
