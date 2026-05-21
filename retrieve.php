<?php

if(isset($_POST['store'])) {
    setcookie("book_name", $_POST['book_name'], time()+3600);
    setcookie("author", $_POST['author'], time()+3600);
    setcookie("price", $_POST['price'], time()+3600);

    echo "Cookies Stored Successfully!<br>";
}

if(isset($_POST['delete'])) {
    setcookie("book_name", "", time()-3600);
    setcookie("author", "", time()-3600);
    setcookie("price", "", time()-3600);

    echo "Cookies Deleted Successfully!<br>";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Books Cookies Example</title>
</head>
<body>

<h2>Enter Book Details</h2>

<form method="post">
    Book Name: <input type="text" name="book_name"><br><br>
    Author: <input type="text" name="author"><br><br>
    Price: <input type="text" name="price"><br><br>

    <button type="submit" name="store">Store</button>
    <button type="submit" name="delete">Delete</button>
</form>

<hr>

<h2>Retrieve Books Data</h2>

<?php
// RETRIEVE COOKIE
if(isset($_COOKIE['book_name']) && isset($_COOKIE['author']) && isset($_COOKIE['price'])) {

    echo "<table border='1'>
            <tr>
                <th>Book Name</th>
                <th>Author</th>
                <th>Price</th>
            </tr>";

    echo "<tr>
            <td>" . $_COOKIE['book_name'] . "</td>
            <td>" . $_COOKIE['author'] . "</td>
            <td>" . $_COOKIE['price'] . "</td>
          </tr>";

    echo "</table>";

} else {
    echo "No cookie data found!";
}
?>

</body>
</html>