<?php
$si = $ci = "";

if(isset($_POST['simple'])) {
    $p = $_POST['principal'];
    $r = $_POST['rate'];
    $t = $_POST['time'];

    $si = ($p * $r * $t) / 100;
}

if(isset($_POST['compound'])) {
    $p = $_POST['principal'];
    $r = $_POST['rate'];
    $t = $_POST['time'];

    $ci = $p * pow((1 + $r/100), $t) - $p;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Interest Calculator</title>
</head>
<body>

<h2>Interest Calculator Form</h2>

<form method="post">
    Principal: <input type="number" name="principal" required><br><br>
    Rate (%): <input type="number" name="rate" required><br><br>
    Time (years): <input type="number" name="time" required><br><br>

    <input type="submit" name="simple" value="Calculate SI">
    <input type="submit" name="compound" value="Calculate CI">
</form>

<h3>Result:</h3>

<?php
if($si != "") {
    echo "Simple Interest = " . $si;
}

if($ci != "") {
    echo "<br>Compound Interest = " . $ci;
}
?>

</body>
</html>