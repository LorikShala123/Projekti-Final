<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    // (later you can save this in database)

    // redirect back to index.php with success message
    header("Location: index.html?success=1");
    exit();
}
?>