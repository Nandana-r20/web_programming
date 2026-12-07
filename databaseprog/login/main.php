<?php
session_start();
?>

<html>
<head>
<title>Login Page</title>
</head>

<body bgcolor="lightyellow">

<center>

<h2>USER LOGIN FORM</h2>

<form action="check.php" method="post">

Username:
<input type="text" name="uname" required>
<br><br>

Password:
<input type="password" name="pword" required>
<br><br>

<input type="submit" name="submit" value="LOGIN">

</form>

</center>

<?php

if(isset($_GET['msg']))
{
    echo "<center>".$_GET['msg']."</center>";
}

?>

</body>
</html>
