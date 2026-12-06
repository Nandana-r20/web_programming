#database

CREATE DATABASE library;

USE library;

CREATE TABLE books (
    accession INT PRIMARY KEY,
    title VARCHAR(100),
    authors VARCHAR(100),
    edition VARCHAR(30),
    publisher VARCHAR(100)
);


#Create a MySQL user for PHP:

CREATE USER 'phpuser'@'localhost' IDENTIFIED BY '1234';

GRANT ALL PRIVILEGES ON library.* TO 'phpuser'@'localhost';

FLUSH PRIVILEGES;
EXIT;




#book.php

<?php
$conn = mysqli_connect("localhost", "phpuser", "1234", "library");

if (!$conn) {
    die("Connection failed");
}

if (isset($_POST['submit'])) {
    $a = $_POST['accession'];
    $t = $_POST['title'];
    $au = $_POST['authors'];
    $e = $_POST['edition'];
    $p = $_POST['publisher'];

    $sql = "INSERT INTO books VALUES ('$a','$t','$au','$e','$p')";

    if (mysqli_query($conn, $sql)) {
        echo "Book added successfully";
    }
}

if (isset($_POST['search'])) {
    $title = $_POST['searchtitle'];

    $sql = "SELECT * FROM books WHERE title LIKE '%$title%'";
    $result = mysqli_query($conn, $sql);

    echo "<h2>Book Search Results</h2>";

    echo "<table border='1' cellpadding='10'>";
    echo "<tr>
    <th>Accession No</th>
    <th>Title</th>
    <th>Authors</th>
    <th>Edition</th>
    <th>Publisher</th>
    </tr>";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>".$row['accession']."</td>";
        echo "<td>".$row['title']."</td>";
        echo "<td>".$row['authors']."</td>";
        echo "<td>".$row['edition']."</td>";
        echo "<td>".$row['publisher']."</td>";
        echo "</tr>";
    }

    echo "</table>";
}
?>

<h2>Book Information</h2>

<form method="post">
    Accession Number:
    <input type="number" name="accession" required><br><br>

    Title:
    <input type="text" name="title" required><br><br>

    Authors:
    <input type="text" name="authors" required><br><br>

    Edition:
    <input type="text" name="edition" required><br><br>

    Publisher:
    <input type="text" name="publisher" required><br><br>

    <input type="submit" name="submit" value="Add Book">
</form>

<hr>

<h2>Search Book</h2>

<form method="post">
    Enter Book Title:
    <input type="text" name="searchtitle" required>
    <input type="submit" name="search" value="Search">
</form>
