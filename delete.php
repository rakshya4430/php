<?php
setcookie("book_name", "", time() - 3600);
setcookie("author", "", time() - 3600);
setcookie("price", "", time() - 3600);

echo "Books data cookies deleted successfully!";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Books Cookies</title>
</head>
<body>

<h2>Current Book Data</h2>

<?php
if(isset($_COOKIE['book_name'])) {
    echo "Book Name: " . $_COOKIE['book_name'] . "<br>";
    echo "Author: " . $_COOKIE['author'] . "<br>";
    echo "Price: " . $_COOKIE['price'];
} else {
    echo "No book data found!";
}
?>

</body>
</html>