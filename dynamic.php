<?php
// Sample data (array)
$students = [
    ["name" => "Rahul", "age" => 20, "course" => "BCA"],
    ["name" => "Simran", "age" => 21, "course" => "BBA"],
    ["name" => "Shreya", "age" => 20, "course" => "BIT"],
    ["name" => "Gita", "age" => 18, "course" => "BSc CS"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dynamic Content Generation</title>
    <style>
        body { font-family: Arial; }

        /* Card style */
        .card-container {
            display: flex;
            gap: 15px;
        }
        .card {
            border: 1px solid #ccc;
            padding: 15px;
            width: 150px;
            border-radius: 8px;
            box-shadow: 2px 2px 5px #aaa;
        }
    </style>
</head>
<body>

<h2>1. Dynamic HTML List</h2>
<ul>
    <?php
    foreach($students as $student) {
        echo "<li>" . $student['name'] . " - " . $student['course'] . "</li>";
    }
    ?>
</ul>

<h2>2. Dynamic HTML Table</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>Age</th>
        <th>Course</th>
    </tr>
    <?php
    foreach($students as $student) {
        echo "<tr>";
        echo "<td>" . $student['name'] . "</td>";
        echo "<td>" . $student['age'] . "</td>";
        echo "<td>" . $student['course'] . "</td>";
        echo "</tr>";
    }
    ?>
</table>

<h2>3. Dynamic Card Layout</h2>
<div class="card-container">
    <?php
    foreach($students as $student) {
        echo "<div class='card'>";
        echo "<h3>" . $student['name'] . "</h3>";
        echo "<p>Age: " . $student['age'] . "</p>";
        echo "<p>Course: " . $student['course'] . "</p>";
        echo "</div>";
    }
    ?>
</div>

</body>
</html>