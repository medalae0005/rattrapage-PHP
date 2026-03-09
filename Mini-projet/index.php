<?php

// debut du session
session_start();

// lire le fichier json (les produits...)
$produits = json_decode(file_get_contents("produits.json"), true);

// initialiser le panier dans la sessionjson_decode(file_get_contents("produits.json"), true);
if(!isset($_SESSION["panier"])) $_SESSION["panier"] = [];

$err="";

// traitement du formulaire a travers une verfication du methode de request (POST)...
if($_SERVER["REQUEST_METHOD"]=="POST"){

    // recuperer les donnees du formulaire
    $product=$_POST["produit"];
    $q=$_POST["quantite"];

    // verification de la quantite
    if(empty($q) || $q<=0) {
        $err="Quantité invalide !";
    }

    else {

        // chercher le produit choisi
        foreach($produits as $p){
            if($p["nom"]==$product){

                // verifier le stock
                if($q <= $p["stock"]){

                    // ajouter le produit au panier
                    $_SESSION["panier"][]=[
                        "nom"=>$p["nom"],
                        "quantite"=>$q,
                        "prix"=>$p["prix"]
                        ];

                } else{
                    $err="Stock insuffisant !";
                }
                
                break;
            }

        }

    }

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Store</title>
</head>
<body>

<h1>Bienvenue</h1>

<!-- formulaire d'achat -->

<form method="post">

<select name="produit">

    <?php

        // afficher les produits dans la liste des options...

        foreach($produits as $p) {
            echo "<option value='".$p["nom"]."'>".$p["nom"]."</option>";
        }
    ?>

</select>

<input type="number" name="quantite">

<button>Acheter</button>

</form>

<?php

// afficher message d'erreur

if(!empty($err)) {
    echo "<p>$err</p>";
}

?>

<!-- tableau du panier -->

<table border="1">

<tr>
<th>Produit</th>
<th>Quantité</th>
<th>Prix</th>
</tr>

<?php

    // afficher les produits du panier
    foreach($_SESSION["panier"] as $a) {
        echo "<tr>";
        echo "<td>".$a["nom"]."</td>";
        echo "<td>".$a["quantite"]."</td>";
        echo "<td>".$a["prix"]."</td>";
        echo "</tr>";
    }

?>

</table>

<br>

<!-- lien vers la facture -->

<a href="facture.php">Visualiser la facture</a>

</body>
</html>