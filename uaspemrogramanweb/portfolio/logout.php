<?php
session_start();

// Menghapus semua session user
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logout</title>
</head>
<body>
    <script>
        alert('Anda berhasil logout');
        window.location.href = 'index.php';
    </script>
</body>
</html>
