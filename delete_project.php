<?php

include("php/db.php");

$id = $_GET["id"];

$sql = "DELETE FROM projects
WHERE id='$id'";

mysqli_query($conn, $sql);

header("Location: dashboard.php");

?>