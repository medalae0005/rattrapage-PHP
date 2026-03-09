<?php

$products = [
    "Jacket" => 50,
    "iPhone" => 100,
    "Sneaker" => 40,
    "SmartWatch" => 30
];

foreach ($products as $product => $price) {
    echo "<td>$product -> $price</td><br>";
}

?>