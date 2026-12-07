<?php

$conn = mysqli_connect("localhost","root","","shop");

if(!$conn)
{
    die("Connection Failed");
}

echo "Database Connected Successfully";

?>
