<?php
error_reporting(0);
ini_set('display_errors',0);
include "../config/db.php";
header('Content-Type: application/json'); 
$id = intval($_GET['id']);

$req = mysqli_query($conn, "SELECT * FROM patients WHERE id = $id");

echo json_encode(mysqli_fetch_assoc($req));
