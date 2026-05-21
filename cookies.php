<?php
// --- STORE COOKIE ---
if (isset($_POST['store'])) {
    // Set cookies to expire in 1 hour
    setcookie("username", $_POST['username'], time() + 3600, "/");
    setcookie("email", $_POST['email'], time() + 3600, "/");
    echo "Cookies have been set successfully! Refresh the page to see them.<br>";
}

// --- RETRIEVE COOKIE ---
if (isset($_POST['retrieve'])) {
    if (isset($_COOKIE['username']) && isset($_COOKIE['email'])) {
        echo "Username: " . $_COOKIE['username'] . "<br>";
        echo "Email: " . $_COOKIE['email'] . "<br>";
    } else {
        echo "No cookies found.<br>";
    }
}

if (isset($_POST['destroy'])) {
    setcookie("username", "", time() - 3600, "/");
    setcookie("email", "", time() - 3600, "/");
    echo "Cookies have been deleted successfully! Refresh the page.<br>";
}
?>

<form method="post">
    <h3>Store Cookies</h3>
    Username: <input type="text" name="username" required><br>
    Email: <input type="email" name="email" required><br>
    <button type="submit" name="store">Store</button>
</form>

<form method="post">
    <h3>Retrieve Cookies</h3>
    <button type="submit" name="retrieve">Retrieve</button>
</form>

<form method="post">
    <h3>Destroy Cookies</h3>
    <button type="submit" name="destroy">Destroy</button>
</form>