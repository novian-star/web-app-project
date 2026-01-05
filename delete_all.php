<?php
include "db.php";
$id = $_GET["id"];
mysqli_query($conn, "DELETE FROM products");
header("Location: index.php");
exit;