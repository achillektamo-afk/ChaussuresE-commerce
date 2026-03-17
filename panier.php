
<?php

session_start();

include ("header.php");

include("fonction.php");
    
 
if (isset($_POST["ok"])) 
    {
        
        //header('location:panier.php');
        $_SESSION['qte'] = $_POST['qte'];
        $req2 = "SELECT * from produits where idproduit=".$_SESSION['query'];
        $resultat = execute_requete($req2);
        $produit = $resultat->fetch_assoc();    
        creationPanier();
        ajouter($produit["idproduit"], $produit["nom"], $_POST['qte'], $produit["prix"]);
        affiche_panier2();
    }
    else
    {

       creationPanier();
       affiche_panier2();
    }
?>

<?php
include("footerA.php")
?>
