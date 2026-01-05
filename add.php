<?php
include "db.php";
$msg = "";

if (isset($_POST["save"])) {
  $name = mysqli_real_escape_string($conn, $_POST["name"]);
  $category = mysqli_real_escape_string($conn, $_POST["category"]);
  $price = $_POST["price"];
  $stock = $_POST["stock"];
  $image_url = mysqli_real_escape_string($conn, $_POST["image_url"]);
  $details = mysqli_real_escape_string($conn, $_POST["details"]);

  $sql = "INSERT INTO products(name,category,price,stock,image_url,details,created_at)
          VALUES('$name','$category','$price','$stock','$image_url','$details',NOW())";
  if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
    exit;
  } else {
    $msg = "เพิ่มไม่สำเร็จ";
  }
}
?>
<!doctype html>
<html>

<head>
  <meta charset="utf-8">
  <title>Add</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Google+Sans+Code:ital,wght@0,300..800;1,300..800&family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="main.css">
</head>

<body>

  <header class="flex items-center p-4 border-b border-neutral-200">
    <h2 class="font-semibold">เพิ่มสินค้า</h2>
  </header>

  <form class="flex flex-col max-w-sm p-4 space-y-4" method="post">
    <label class="floating-label">
      <span>Name</span>
      <input class="input w-full" type="text" name="name" required>
    </label>
    <label class="floating-label">
      <span>Category</span>
      <input class="input w-full" type="text" name="category" required>
    </label>
    <label class="floating-label">
      <span>Price</span>
      <input class="input w-full" type="number" name="price" required>
    </label>
    <label class="floating-label">
      <span>Stock</span>
      <input class="input w-full" type="number" name="stock" required>
    </label>
    <label class="floating-label">
      <span>Image URL</span>
      <input class="input w-full" type="text" name="image_url">
    </label>
    <label class="floating-label">
      <span>Details</span>
      <textarea class="textarea w-full" name="details"></textarea>
    </label>

    <div class="flex justify-between">
      <a class="btn btn-sm" href="index.php">
        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
          class="lucide lucide-undo2-icon lucide-undo-2">
          <path d="M9 14 4 9l5-5" />
          <path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5a5.5 5.5 0 0 1-5.5 5.5H11" />
        </svg>
        <span>กลับ</span>
      </a>

      <button class="btn btn-primary btn-sm" name="save">
        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
          class="lucide lucide-save-icon lucide-save">
          <path
            d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z" />
          <path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7" />
          <path d="M7 3v4a1 1 0 0 0 1 1h7" />
        </svg>
        <span>บันทึก</span>
      </button>
    </div>
  </form>

  <p>
    <?php echo $msg; ?>
  </p>

</body>

</html>