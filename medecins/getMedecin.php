<?php
include "../config/db.php";

$id = $_GET['id'];

$req = mysqli_query($conn, "SELECT * FROM medecins WHERE id = $id");

echo json_encode(mysqli_fetch_assoc($req));
