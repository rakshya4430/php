<?php
session_start();

if (isset($_POST['store'])) {
    $_SESSION['username'] = $_POST['username'];
    $_SESSION['email'] = $_POST['email'];
    echo "Session data stored successfully!<br>";
}

if (isset($_POST['retrieve'])) {
    if (isset($_SESSION['username']) && isset($_SESSION['email'])) {
        echo "Username: " . $_SESSION['username'] . "<br>";
        echo "Email: " . $_SESSION['email'] . "<br>";
    } else {
        echo "No session data found.<br>";
    }
}

if (isset($_POST['destroy'])) {
    session_unset();     // Remove all session variables
    session_destroy();   // Destroy the session
    echo "Session destroyed successfully!<br>";
}
?>

<form method="post">
    <h3>Store Session Data</h3>
    Username: <input type="text" name="username" required><br><br>
    Email: <input type="email" name="email" required><br>
    <button type="submit" name="store">Store</button>
</form>

<form method="post">
    <h3>Retrieve Session Data</h3>
    <button type="submit" name="retrieve">Retrieve</button>
</form>

<form method="post">
    <h3>Destroy Session</h3>
    <button type="submit" name="destroy">Destroy</button>
</form>