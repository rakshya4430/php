<?php
$servername = "localhost";
$username = "root";      
$password = "";          
$dbname = "lab_3";     
$conn = new mysqli($servername, $username, $password);

if($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS $dbname");
$conn->select_db($dbname);

$table_sql = "CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    gender VARCHAR(10),
    faculty VARCHAR(50)
)";
$conn->query($table_sql);


$msg = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $faculty = $_POST['faculty'] ?? '';

    if(empty($name) || empty($email) || empty($password) || empty($phone)) {
        $msg = "All fields are required!";
    }
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Invalid Email!";
    }
    elseif(!preg_match("/^[0-9]{10}$/", $phone)) {
        $msg = "Phone must be 10 digits!";
    }
    else {
        $sql = "INSERT INTO registrations (name,email,password,phone,gender,faculty)
                VALUES ('$name','$email','$password','$phone','$gender','$faculty')";

        if($conn->query($sql)) {
            $msg = "Registration Successful!";
        } else {
            $msg = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        h2 {
            margin-left: 20px;
        }

        form {
            background: white;
            padding: 20px;
            width: 300px;
            border-radius: 10px;
            margin-left: 20px; 
            margin-top: 20px;
        }

        input[type="text"], input[type="password"], select {
            width: 90%;
            padding: 8px;
            margin: 5px 0;
        }

        input[type="submit"] {
            padding: 8px 15px;
            margin-top: 10px;
            cursor: pointer;
        }

        p {
            margin-left: 20px;
            font-weight: bold;
            color: green;
        }
    </style>
</head>
<body>

<h2>Registration Form</h2>

<form method="post">
    Name: <input type="text" name="name" required><br>
    Email: <input type="text" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    Phone: <input type="text" name="phone" required><br>

    Gender:<br>
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female <br><br>

    Faculty:
    <select name="faculty">
        <option value="BCA">BCA</option>
        <option value="BBA">BBA</option>
        <option value="BIT">BIT</option>
    </select><br><br>

    <input type="submit" value="Register">
</form>

<p><?php echo $msg; ?></p>

</body>
</html>