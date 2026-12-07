<?php

include("conn.php");

$result = mysqli_query($conn,"SELECT * FROM product");

echo "<h2>PRODUCT DETAILS</h2>";

echo "<table border='1' cellpadding='10'>";

echo "<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
</tr>";

while($row = mysqli_fetch_assoc($result))
{
    echo "<tr>";
    echo "<td>".$row['id']."</td>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['price']."</td>";
    echo "</tr>";
}

echo "</table>";

mysqli_close($conn);

?>
