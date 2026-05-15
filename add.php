<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['title'];

    mysqli_query($conn, "INSERT INTO tasks(title) VALUES('$title')");

    header("Location: index.php");
}
?>