<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    // TEST LOGIN
    if ($email == "test@gmail.com" && $password == "1234") {

        header("Location: index.html?login=success");
        exit();

    } else {

        header("Location: krijo.php?login=error");
        exit();

    }
}
?>