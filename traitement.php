<?php
session_start();
include ("header.php");
require_once("fonction.php");
if(isset($_GET["par"]))
{
    $req5 ="SELECT idcommande FROM commande ORDER BY idcommande DESC LIMIT 1";
    $res =execute_requete($req5);
    $produit=$res->fetch_assoc();
    //recup de l'id de la commande
    $idcommande=(int)$produit['idcommande']+1;
    $c=count($_SESSION['panier']['idproduit']);
    echo("<br> <table class=table table-bordered table-sm>
    <thead>
      <tr><th colspan=2><h3 align=center><b>DETAILS DE LA COMMANDE</b></h3></th></tr></thead><tbody>");
    echo("<tr><td>Commande Numero</td><td align=center>".$idcommande."</td></tr>");
    echo("<tr><td>Nombre d'articles commandés</td><td align=center>".$c."</td></tr>");
    echo("<tr><td colspan=2 align=center><h3>LISTE DES ARTICLES</h3></td></tr>");
    
    for ($i=0; $i <$c ; $i++) {
        $j = $i +1;
        echo("<tr><td>Article ".$j."</td><td align=center>".$_SESSION['panier']['nom'][$i]."</td></tr>");
    }
    
 
    echo("<tr><td>Montant du panier</td><td align=center>".montant_global()."$</td></tr>");
    echo("<tr><td>Frais de livraison</td><td align=center>gratuit</td></tr>");
    $taxes = (int)montant_global()*0.15;
    $mg = (int)montant_global()+$taxes;
    echo("<tr><td>Taxes</td><td align=center>".$taxes."$</td></tr>");
    echo("<tr><td>Montant total à payer</td><td align=center>".$mg."$</td></tr>");

    $conn=execute_conn();
    $req="INSERT INTO commande(date,etat,prix) VALUES ('".date('m.d.y')."','en cours',".$mg.")";
    
    if (mysqli_query($conn, $req)) {
          echo "<tr><td colspan=2 align=center><h3>EFFECTUER LE PAIEMENT PAR PAYPAL</h3></td></tr></tbody></table><div style=margin-left:680px>";
} else {
      echo "Erreur : " . $req . "<br>" . mysqli_error($conn);
}
 
//afficher le bouton de paiement 
 
require_once("PayPal_button.php");
echo "</div>";
 
//Effacer le contenu du panier et creer a nouveau le panier 
session_destroy();
creationPanier();
 
}

include("footerA.php")
?>

























