<?php

session_start();

if(!isset($_SESSION['login_user']))
{
    header("Location: main.php");
    exit();
}

?>

<html>
<body bgcolor="lightblue">

<h1 align="center">WELCOME</h1>

<h2 align="center">

<?php
echo htmlspecialchars($_SESSION['login_user']);
?>

</h2>

<center>

<a href="logout.php">LOGOUT</a>

</center>

</body>
</html>
