<?php
include "db.php";

// รับคำค้น และผลลัพธ์ที่ถูกส่งกลับมา
$q = $_GET["q"] ?? "";
$ids = $_GET["ids"] ?? "";   // ตัวอย่าง: "10,9,2"
$total = $_GET["total"] ?? "0";
$hasResult = false;

// ถ้ามี ids ให้ดึงข้อมูลเฉพาะที่เจอมาแสดง
$result = null;
if ($ids != "") {
  // กันพัง: ให้เหลือแต่เลขกับ comma
  $ids_clean = preg_replace("/[^0-9,]/", "", $ids);

  if ($ids_clean != "") {
    $sql = "SELECT * FROM products WHERE id IN ($ids_clean) ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    $hasResult = true;
  }
}
?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Lab2 - Global Search</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Google+Sans+Code:ital,wght@0,300..800;1,300..800&family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="main.css">
</head>

<body>

  <header class="flex items-center p-4 border-b border-neutral-200">
    <h2 class="font-semibold">Lab 2: ค้นหาสินค้า</h2>
  </header>

  <!-- ฟอร์มส่งไป search_db.php -->
  <form class="flex p-4 gap-2" method="get" action="search_db.php">
    <label class="input ">
      <input name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="พิมพ์ชื่อ/หมวด/ราคา/สต็อก">
      <button type="submit">
        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
          class="lucide lucide-search-icon lucide-search">
          <path d="m21 21-4.34-4.34" />
          <circle cx="11" cy="11" r="8" />
        </svg>
      </button>
    </label>

    <a class="btn btn-square" href="search.php">
      <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
        class="lucide lucide-x-icon lucide-x">
        <path d="M18 6 6 18" />
        <path d="m6 6 12 12" />
      </svg>
    </a>
  </form>


  <p class="p-4 border-t border-neutral-200">
    <span class="text-neutral-500">ผลการค้นหา:</span>
    <span><?php echo htmlspecialchars($q); ?></span>
  </p>
  <hr>

  <table class="table">
    <tr>
      <th>ID</th>
      <th>Image</th>
      <th>Name</th>
      <th>Category</th>
      <th>Price</th>
      <th>Stock</th>
      <th>Details</th>
      <th>Created</th>
      <th>Time</th>
    </tr>

    <?php if ($hasResult && $result && mysqli_num_rows($result) > 0) { ?>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td>
            <?php echo $row["id"]; ?>
          </td>
          <td>
            <?php if (!empty($row["image_url"])) { ?>
              <img src="<?php echo $row["image_url"]; ?>" width="100">
            <?php } else { ?>
              N/A
            <?php } ?>
          </td>
          <td>
            <?php echo $row["name"]; ?>
          </td>
          <td>
            <?php echo $row["category"]; ?>
          </td>
          <td>
            <?php echo $row["price"]; ?>
          </td>
          <td>
            <?php echo $row["stock"]; ?>
          </td>
          <td>
            <?php echo $row["details"]; ?>
          </td>
          <td class="whitespace-nowrap">
            <?php echo explode(" ", $row["created_at"])[0]; ?>
          </td>
          <td class="whitespace-nowrap">
            <?php echo explode(" ", $row["created_at"])[1]; ?>
          </td>
        </tr>
      <?php } ?>
    <?php } else { ?>
      <tr>
        <td colspan="6">ยังไม่มีผลลัพธ์ (หรือยังไม่ได้ค้นหา)</td>
      </tr>
    <?php } ?>
  </table>

  <p class="p-4 border-t border-neutral-200 text-sm">
    จำนวนผลลัพธ์ที่ค้นเจอ:
    <?php echo $total; ?> รายการ
  </p>

</body>

</html>