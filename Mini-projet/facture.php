<?php

// debut de session
session_start();

// variable pour calculer le total general
$total=0;

?>

<!DOCTYPE html>
<html>
<head>
<title>Facture</title>
</head>
<body>

<h1>Facture</h1>

<!-- tableau de la facture -->

<table border="1">

<tr>
<th>Produit</th>
<th>Quantité</th>
<th>Prix</th>
<th>Total</th>
</tr>

<?php

    // parcourir les produits du panier
    foreach($_SESSION["panier"] as $a) {

        // calcul du total pour chaque produit
        $t=$a["quantite"]*$a["prix"];

        // ajouter au total general
        $total+=$t;

        // afficher les informations dans le tableau
        echo "<tr>";
        echo "<td>".$a["nom"]."</td>";
        echo "<td>".$a["quantite"]."</td>";
        echo "<td>".$a["prix"]."</td>";
        echo "<td>".$t."</td>";
        echo "</tr>";
    }

?>

<!-- ligne du total general -->

<tr>
<td colspan="3">Total à payer</td>
<td><?php echo $total; ?></td>
</tr>

</table>

<br>

<!-- lien retour vers le store -->

<a href="index.php">Retour</a>

</body>
</html>