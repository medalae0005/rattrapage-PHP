<?php
$student = [
    "name" => "Ali",
    "age" => 22,
    "city" => "Casablanca"
];
?>

<!DOCTYPE html>
<html>
<body>

<h2>Student Info:</h2>

<p>Name: <?php echo $student["name"]; ?></p>
<p>Age: <?php echo $student["age"]; ?></p>
<p>City: <?php echo $student["city"]; ?></p>

</body>
</html>