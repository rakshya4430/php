<?php
$marks = [];
$total = 0;
$percentage = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $marks = [
        "SAD" => $_POST['SAD'] ?? 0,
        "DSA" => $_POST['DSA'] ?? 0,
        "JAVA" => $_POST['JAVA'] ?? 0,
        "WEB" => $_POST['WEB'] ?? 0,
        "STAT" => $_POST['STAT'] ?? 0
    ];

    // Calculate total
    foreach($marks as $m) {
        $total += $m;
    }

    $percentage = $total / 5;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Marksheet</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            text-align: center;
        }

        form {
            margin-top: 20px;
        }

        input {
            padding: 5px;
            margin: 5px;
        }

        .marksheet {
            width: 400px;
            border: 2px solid black;
            padding: 20px;
            margin: 20px auto;
            background: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
        }

        th {
            background: #ddd;
        }
    </style>
</head>
<body>

<h2>Enter Marks</h2>

<form method="post">
    SAD: <input type="number" name="SAD" required><br>
    DSA: <input type="number" name="DSA" required><br>
    JAVA: <input type="number" name="JAVA" required><br>
    WEB: <input type="number" name="WEB" required><br>
    STAT: <input type="number" name="STAT" required><br><br>

    <input type="submit" value="Generate Marksheet">
</form>

<?php if(!empty($marks)) { ?>

<div class="marksheet">
    <h3>Student Marksheet</h3>

    <table>
        <tr>
            <th>Subject</th>
            <th>Marks</th>
        </tr>

        <?php foreach($marks as $subject => $mark) { ?>
            <tr>
                <td><?php echo $subject; ?></td>
                <td><?php echo $mark; ?></td>
            </tr>
        <?php } ?>

        <tr>
            <th>Total</th>
            <th><?php echo $total; ?></th>
        </tr>

        <tr>
            <th>Percentage</th>
            <th><?php echo $percentage . "%"; ?></th>
        </tr>
    </table>
</div>

<?php } ?>

</body>
</html>