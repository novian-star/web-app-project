<?php
include "db.php";
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>Lab1 - Products</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Google+Sans+Code:ital,wght@0,300..800;1,300..800&family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="main.css">
</head>

<body>

  <header class="flex items-center p-4 border-b border-neutral-200">
    <h2 class="font-semibold">Lab 1: ตารางสินค้า</h2>

    <a class="btn btn-primary btn-sm ms-auto" href="add.php">
      <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
        class="lucide lucide-plus-icon lucide-plus">
        <path d="M5 12h14" />
        <path d="M12 5v14" />
      </svg>
      <span>เพิ่มสินค้า</span>
    </a>
  </header>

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
      <th>Action</th>
    </tr>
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
        <td>
          <?php echo explode(" ", $row["created_at"])[0]; ?>
        </td>
        <td>
          <?php echo explode(" ", $row["created_at"])[1]; ?>
        </td>
        <td>
          <div class="flex gap-2">
            <a class="btn btn-square btn-sm" href="edit.php?id=<?php echo $row["id"]; ?>">
              <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-pencil-icon lucide-pencil">
                <path
                  d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                <path d="m15 5 4 4" />
              </svg>
            </a>
            <a class="btn btn-error btn-square btn-sm" href="delete.php?id=<?php echo $row["id"]; ?>"
              onclick="return confirm('ลบจริงไหม?')">
              <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-trash-icon lucide-trash">
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                <path d="M3 6h18" />
                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
              </svg>
            </a>
          </div>
        </td>
      </tr>
    <?php } ?>
  </table>

  <div class="p-4 border-t border-neutral-200">
    <a class="btn btn-error btn-sm" href="delete_all.php" onclick="return confirm('ลบสินค้าทั้งหมดจริงไหม?')">
      <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
        class="lucide lucide-trash-icon lucide-trash">
        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
        <path d="M3 6h18" />
        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
      </svg>
      <span>ลบสินค้าทั้งหมด</span>
    </a>
  </div>

</body>

</html>