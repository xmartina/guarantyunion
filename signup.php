<?php
header("Location: ./signup/verify-registration.php");
exit;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="0;url=./signup/verify-registration.php">
    <title>Redirecting to Account Registration...</title>
</head>
<body>
    <script>
        window.location.replace('./signup/verify-registration.php');
    </script>
</body>
</html>