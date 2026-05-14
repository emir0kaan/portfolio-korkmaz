<?php

session_start();

include("php/db.php");

if(isset($_POST["login"])){

    $username = $_POST["username"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM admins
    WHERE username='$username'
    AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        $_SESSION["admin"] = $username;

        header("Location: dashboard.php");

        exit();

    }else{

        $error = "Invalid username or password.";

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Admin Login</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<section class="contact-section">

    <h1>Admin Login</h1>

    <form method="POST">

        <input
        type="text"
        name="username"
        placeholder="Username">

        <input
        type="password"
        name="password"
        placeholder="Password">

        <button
        type="submit"
        name="login">

            Login

        </button>

    </form>

    <?php

    if(isset($error)){

        echo "<p style='color:red;'>$error</p>";

    }

    ?>

</section>

</body>

</html>