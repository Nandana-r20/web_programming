<?php

include "connect.php";

session_start();

if(isset($_POST["submit"]))
{
    $uname = $_POST["uname"];
    $pword = $_POST["pword"];

    $sql = "SELECT * FROM loginform WHERE uname=?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s",$uname);
    $stmt->execute();

    $result = $stmt->get_result();

    if($row = $result->fetch_assoc())
    {
        if($row["pword"] == $pword)
        {
            $_SESSION["login_user"] = $uname;

            header("Location: welcome.php");
            exit();
        }
        else
        {
            header("Location: main.php?msg=Wrong Password");
            exit();
        }
    }
    else
    {
        header("Location: main.php?msg=Wrong Username");
        exit();
    }
}

?>
