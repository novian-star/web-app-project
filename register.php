<?php
include "db.php";
$msg = "";

if (isset($_POST["register"])) {
    $user = $_POST["username"];
    $password = $_POST["password"];

    // เช็คซ้ำแบบง่าย
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "username ซ้ำ";
    } else {
        mysqli_query($conn, "INSERT INTO users(username,password) VALUES('$user','$password')");
        $msg = "สมัครสมาชิกสำเร็จ";

        $_SESSION["user"] = $user;
        // เก็บ log
        mysqli_query($conn, "INSERT INTO login_logs(username,status,time) VALUES('$u','success',NOW())");

        header("Location: home.php");
    }
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap');

        body {
            font-family: 'Google Sans', sans-serif;
        }
    </style>
</head>

<body>
    <!-- <div class="box">
        <h2>Register</h2>

        <form method="post" active="register.php">
            <input name="username" placeholder="username" required>
            <input name="password" placeholder="password" type="password" required>
            <button name="register">Register</button>
        </form>

        <?php if ($msg != "") { ?>
            <div class="msg"><?php echo $msg; ?></div>
        <?php } ?>

        <p>มีบัญชีแล้ว? <a href="login.php">Login</a></p>
    </div> -->
    <div class="flex items-start sm:items-center justify-center w-dvw h-dvh p-8 bg-pink-100">
        <div
            class="w-full max-w-md min-h-[640px] p-8 sm:p-12 space-y-4 sm:space-y-6 bg-white border border-neutral-200 rounded shadow-sm">
            <h1 class="font-bold text-5xl text-center">Register</h1>

            <form method="post" action="register.php" class="space-y-4">
                <div class="flex flex-col">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" required
                        class="px-2.5 py-1.5 border border-neutral-200 rounded text-sm" />
                </div>
                <div class="flex flex-col">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required
                        class="px-2.5 py-1.5 border border-neutral-200 rounded text-sm" />
                </div>

                <div class="flex items-center">
                    <p class="text-sm">
                        <a href="login.php" class="px-2.5 py-1.5 underline">Login</a>
                    </p>

                    <button class="px-4 py-1.5 ms-auto hover:bg-neutral-100 border border-neutral-200 rounded text-sm"
                        name="register">
                        Register
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>