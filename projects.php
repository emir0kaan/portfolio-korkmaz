<?php

include("php/db.php");

$sql = "SELECT * FROM projects";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header>
<nav class="navbar">



    <div class="logo">
        Emir Kaan Korkmaz
    </div>

    <div class="hamburger">

        <span></span>
        <span></span>
        <span></span>

    </div>

    <ul class="nav-links">
        <li><a href="index.html">Home</a></li>
        <li><a href="index.html#about">About</a></li>
        <li><a href="projects.php">Projects</a></li>
        <li><a href="contact.php">Contact</a></li>
    </ul>

    <button id="theme-toggle">
        Dark Mode
    </button>

</nav>
    </header>

<section class="projects">

    <h1>My Projects</h1>

    <?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="project-card">

    <h2>
        <?php echo $row['title']; ?>
    </h2>

    <p>
        <?php echo $row['description']; ?>
    </p>

</div>

    <?php } ?>

</section>
<script src="js/app.js"></script>
</body>

</html>