<?php
session_start();
$host = "localhost";
$user = "root";        
$pass = "";            
$dbname = "lab_3";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 

    $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $password);
    if ($stmt->execute()) {
        echo "User registered successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            if (isset($_POST['remember'])) {
                setcookie("user_id", $user['id'], time() + 86400, "/");
                setcookie("username", $user['username'], time() + 86400, "/");
            }

            echo "Login successful! Welcome, " . $user['username'];
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "User not found!";
    }
}

if (isset($_POST['logout'])) {
    session_unset();     
    session_destroy();   
    setcookie("user_id", "", time() - 3600, "/");
    setcookie("username", "", time() - 3600, "/");

    echo "You have been logged out.";
}
?>
<h2>Register</h2>
<form method="post">
    Username: <input type="text" name="username" required><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit" name="register">Register</button>
</form>

<h2>Login</h2>
<form method="post">
    Username: <input type="text" name="username" required><br>
    Password: <input type="password" name="password" required><br>
    Remember Me: <input type="checkbox" name="remember"><br>
    <button type="submit" name="login">Login</button>
</form>

<h2>Logout</h2>
<form method="post">
    <button type="submit" name="logout">Logout</button>
</form>