<?php

include "config.php";

$id=$_GET['id'];

$sql="DELETE FROM feedback WHERE id=$id";

$conn->query($sql);

header("Location:index.php");

?>