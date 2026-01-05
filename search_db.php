<?php
include "db.php";

$q = $_GET["q"] ?? "";
$q_esc = mysqli_real_escape_string($conn, $q);

$sql = "SELECT id FROM products";

if ($q != "") {
  $sql .= " WHERE 
        (
        id LIKE '%$q_esc%' OR
        name LIKE '%$q_esc%' OR 
        category LIKE '%$q_esc%' OR 
        price LIKE '%$q_esc%' OR 
        stock LIKE '%$q_esc%' OR
        details LIKE '%$q_esc%'
        )
        
    ";
}

$sql .= " ORDER BY id DESC";
$res = mysqli_query($conn, $sql);

// รวม id ที่ค้นเจอเป็น "1,2,3"
$ids = [];
while ($row = mysqli_fetch_assoc($res)) {
  $ids[] = $row["id"];
}
$ids_str = implode(",", $ids);

$total = count($ids);

// ส่งกลับไปหน้า search.php
header("Location: search.php?q=" . urlencode($q) . "&ids=" . urlencode($ids_str) . "&total=" . urlencode($total));
exit;