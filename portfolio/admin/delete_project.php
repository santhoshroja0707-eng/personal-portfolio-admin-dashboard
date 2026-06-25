<?php

include 'db_connect.php';

$id = $_GET['id'];

$sql = "DELETE FROM projects WHERE id=$id";

if(mysqli_query($conn,$sql))
{
    header("Location:view_projects.php");
}

?>