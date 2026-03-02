<!DOCTYPE html>
<html>
<head>
    <title>Divisors Finder</title>
</head>
<body>

<h1>Welcome</h1><br>
<p>Enter a number : </p>

<form method="POST">
    <input type="number" name="num" placeholder="Enter a number" required>
    <button type="submit">Submit</button>
</form>

<?php

if($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['num'])) {

    $num = $_POST['num'];

    echo "<h3>Divisors of $num :</h3>";

    for($i = 1; $i <= $num; $i++) {

        if($num % $i == 0) {
            echo $i . "<br>";
        }
    }
}
?>

</body>
</html>