<?php
$error = isset($_GET["login"]) && $_GET["login"] == "error";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="krijo.css">
</head>

<body>

<div class="container">

    <form action="login.php" method="POST" class="form-box">

        <h2>Log In</h2>

        <input type="email" name="email" placeholder="Enter email" required>

        <input type="password" name="password" placeholder="Enter password" required>

        <button type="submit" class="btn">Log In</button>

        

        <?php if ($error): ?>
            <p class="msg" style="color:red;">Wrong email or password!</p>
        <?php endif; ?>

    </form>

</div>

</body>
</html>