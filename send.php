<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];

    // optional: you can save or email it here

    header("Location: index.html?sent=1");
    exit();
}
?>