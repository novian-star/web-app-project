<?php
include "db.php";

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap');

        body {
            font-family: 'Google Sans', sans-serif;
        }
    </style>
</head>

<body>
    <div class="flex flex-col w-dvw h-dvh">
        <header class="h-16 border-b border-neutral-200">
            <div class="flex items-center max-w-7xl h-full px-4 sm:px-6 mx-auto">
                <h2 class="font-medium text-xl">Home</h2>

                <div class="ms-auto">
                    <a href="logout.php" class="block px-1.5 py-1.5 border border-neutral-200 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-log-out-icon lucide-log-out">
                            <path d="m16 17 5-5-5-5" />
                            <path d="M21 12H9" />
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        </svg>
                    </a>
                </div>
            </div>
        </header>

        <div class="flex-1 flex items-center justify-center text-3xl">
            <p>👋 สวัสดีคุณ <?php echo $_SESSION["user"]; ?>!</p>
        </div>
    </div>
</body>

</html>