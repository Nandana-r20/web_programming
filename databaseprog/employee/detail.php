<?php

include("conn.php");

$sql = "INSERT INTO product VALUES(4,'Eraser',5)";

if(mysqli_query($conn,$sql))
{
    echo "<br>Data Inserted Successfully";
}
else
{
    echo "<br>Error: ".mysqli_error($conn);
}

mysqli_close($conn);

?>
