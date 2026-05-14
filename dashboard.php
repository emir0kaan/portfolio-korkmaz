<?php

session_start();

include("php/db.php");

if(!isset($_SESSION["admin"])){

    header("Location: login.php");

    exit();

}
if(isset($_POST["add_project"])){

    $title = $_POST["title"];
    $description = $_POST["description"];


    $sql = "INSERT INTO projects
    (title, description)

    VALUES

    ('$title', '$description')";

    mysqli_query($conn, $sql);

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

<section class="dashboard-section">

    <h1>Admin Dashboard</h1>

    <form class="dashboard-form" method="POST">

        <input 
            type="text"
            name="title"
            placeholder="Project Title"
        >

        <textarea
            name="description"
            placeholder="Project Description"
        ></textarea>

        <button type="submit" name="add_project">
            Add Project
        </button>

    </form>

    <h2>Contact Messages</h2>



    <?php

$sql = "SELECT * FROM contacts ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){

?>


<div class="project-card">

    <h3>
        <?php echo $row["name"]; ?>
    </h3>

    <p>
        <?php echo $row["email"]; ?>
    </p>

    <p>
        <?php echo $row["message"]; ?>
    </p>

</div>

<?php } ?>

    <a href="logout.php" class="btn">
        Logout
    </a>

</section>

</body>

</html>