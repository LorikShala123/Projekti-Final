<?php
$success = isset($_GET["success"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign Up</title>
    <link rel="stylesheet" href="llogari.css">
</head>

<body>

<div class="container">

    <form action="register.php" method="POST" class="form-box">

    <center>
        <h2>Create Account</h2>

        <input type="text" name="name" placeholder="Enter name" required>

        <input type="text" name="last name" placeholder="Enter last name" required>

        <input type="email" name="email" placeholder="Enter email" required>

        <input type="password" name="password" placeholder="Enter password" required>

        <button type="submit" class="btn">Sign Up</button>

        

    </center>


        <?php if ($success): ?>
            <p class="msg">Account created successfully!</p>
        <?php endif; ?>

    </form>

</div>

</body>
</html>