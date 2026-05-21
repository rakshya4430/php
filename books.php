<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "lab_3";
$conn = mysqli_connect($host, $user, $password, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
     $id = $_POST['id'];
    $title = $_POST['title'];
    $publisher = $_POST['publisher'];
    $author = $_POST['author'];
    $edition = $_POST['edition'];
    $no_of_page = $_POST['no_of_page'];
    $price = $_POST['price'];
    $publish_date = $_POST['publish_date'];
    $isbn = $_POST['isbn'];

    $sql = "INSERT INTO books 
    (id, title, publisher, author, edition, no_of_page, price, publish_date, isbn)
    VALUES 
    ('$id', '$title', '$publisher', '$author', '$edition', '$no_of_page', '$price', '$publish_date', '$isbn')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>Book data inserted successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Entry Form</title>
</head>
<body>

<h2>Enter Book Details</h2>

<form method="post">
    ID: <input type="number" name="id" required><br><br>
    Title: <input type="text" name="title" required><br><br>
    Publisher: <input type="text" name="publisher" required><br><br>
    Author: <input type="text" name="author" required><br><br>
    Edition: <input type="text" name="edition"><br><br>
    No of Pages: <input type="number" name="no_of_page"><br><br>
    Price: <input type="text" name="price"><br><br>
    Publish Date: <input type="date" name="publish_date"><br><br>
    ISBN: <input type="text" name="isbn"><br><br>
    <input type="submit" value="Save Book">
</form>
</body>
</html>