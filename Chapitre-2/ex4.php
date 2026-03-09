<?php
$products = [
    ["name" => "Laptop", "price" => 8000],
    ["name" => "Phone", "price" => 3000],
    ["name" => "Tablet", "price" => 2500],
    ["name" => "Headphones", "price" => 500]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products Table</title>
</head>
<body>

<h2>Products</h2>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Price</th>
        <th>Price with TVA (20%)</th>
    </tr>

    <?php
    foreach($products as $product){
        $priceWithTVA = $product["price"] * 1.2;

        echo "<tr>";
        echo "<td>".$product["name"]."</td>";
        echo "<td>".$product["price"]." DH</td>";
        echo "<td>".$priceWithTVA." DH</td>";
        echo "</tr>";
    }
    ?>

</table>

</body>
</html>