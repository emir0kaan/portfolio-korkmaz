<?php

include("php/db.php");

if(isset($_POST["send"])){

    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    $sql = "INSERT INTO contacts
    (name, email, message)

    VALUES

    ('$name', '$email', '$message')";

    mysqli_query($conn, $sql);

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Contact</title>

    <link rel="stylesheet" href="css/style.css">

</head>


<body>

    <!-- NAVBAR -->

    <header>

<nav class="navbar">

    <div class="logo">
        Emir Kaan Korkmaz
    </div>

    <ul class="nav-links">
        <li><a href="index.html">Home</a></li>
        <li><a href="index.html#about">About</a></li>
        <li><a href="projects.php">Projects</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>

<button type="button" id="theme-toggle">
    Dark Mode
</button>

</nav>

    </header>

    <!-- CONTACT SECTION -->

    <section class="contact-section">

        <h1>Contact Me</h1>

        <form
            id="contact-form"
            method="POST"
            action="">

            <input
            type="text"
            id="name"
            name="name"
            placeholder="Your Name">

            <input
            type="email"
            id="email"
            name="email"
            placeholder="Your Email">

            <textarea
            id="message"
            name="message"
            placeholder="Your Message"></textarea>

            <button
                type="submit"
                name="send">        
                Send Message
            </button>

        </form>

        <p id="form-message"></p>

    </section>

    <script src="js/app.js"></script>

</body>

</html>