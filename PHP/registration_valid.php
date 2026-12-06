
<html>
<head>
    <title>Student Registration</title>
</head>

<body>

<h2>Student Registration Form</h2>

<form method="post">

    Name:
    <input type="text" name="name"><br><br>

    Email:
    <input type="text" name="email"><br><br>

    Phone Number:
    <input type="text" name="phone"><br><br>

    Password:
    <input type="password" name="password"><br><br>

    Age:
    <input type="number" name="age"><br><br>

    Course:
    <input type="text" name="course"><br><br>

    <input type="submit" name="submit" value="Register">

</form>

<?php

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $age = $_POST['age'];
    $course = $_POST['course'];

    if(empty($name) || empty($email) || empty($phone) ||
       empty($password) || empty($age) || empty($course))
    {
        echo "Please fill all fields";
    }

    elseif(strlen($phone) != 10)
{
    echo "Enter a valid 10 digit phone number";
}

    elseif(strlen($password) < 8)
    {
        echo "Password must contain at least 8 characters";
    }

    else
    {
        echo "<h3>Registration Successful</h3>";

        echo "Name: " . $name . "<br>";
        echo "Email: " . $email . "<br>";
        echo "Phone: " . $phone . "<br>";
        echo "Age: " . $age . "<br>";
        echo "Course: " . $course;
    }
}

?>

</body>
</html>
