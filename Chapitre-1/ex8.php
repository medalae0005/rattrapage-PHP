<?php
$i = 1;
$sum = 0;

while($i <= 50) {
    $sum += $i;
    $i++;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sum of Numbers</title>
</head>
<body>

<h2>
    <?php echo "The sum from 1 to 50 is: " . $sum; ?>
</h2>

</body>
</html>