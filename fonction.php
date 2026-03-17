<?php

function execute_immedia($requete){
    $mysqli = new mysqli("localhost","root","","chaussurechic");
    if($mysqli->connect_error){
        echo "erreur de connexion";
    }
    $resultat = $mysqli->query($requete);
    return $resultat ;
}
// Creation du panier
function creationPanier(){
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = array();
        $_SESSION['panier']['idproduit'] = array();
        $_SESSION['panier']['nom'] = array();
        $_SESSION['panier']['qteProduit'] = array();
        $_SESSION['panier']['prixProduit'] = array();

        $_SESSION['panier']['verrou'] = false;
    }
    return true;
}

// Ajouter au panier
function ajouter($idproduit,$nom,$qteproduit,$prixproduit){
    creationPanier();
    
    $positionProduit = array_search($idproduit, $_SESSION['panier']['idproduit']);
    $kk =-1;
    foreach ($_SESSION['panier']['idproduit'] as $key => $value) {
        if($value==$idproduit)
            {
          $kk = $key;
            }
  
    }
    if($kk ==-1)
        {
       array_push( $_SESSION['panier']['idproduit'],$idproduit);
       array_push( $_SESSION['panier']['nom'],$nom);
       array_push( $_SESSION['panier']['qteProduit'],$qteproduit);
       array_push( $_SESSION['panier']['prixProduit'],$prixproduit);
     
        }
        else
            {
                $_SESSION['panier']['qteProduit'][$positionProduit] += $qteproduit ;
            }
}

// excecuter la requete
  function execute_requete($requete)
  {
      $mysqli=new mysqli("localhost",
      "root",
      "",
      "chaussurechic");

      if($mysqli->connect_error) die (" Erreur de connexion");


      $resultat=$mysqli->query($requete);

      if(!$resultat)
      { 
          die("Erreur sur la requete SQL")  ;
      }
$mysqli -> close();
return $resultat;
}

  function execute_conn()
  {
        $mysqli=new mysqli("localhost",
        "root",
        "",
        "chaussurechic");

      if($mysqli->connect_error) die (" Erreur de connexion");

      return $mysqli;
  } 
  // Montant globale
    function montant_global()
    {
    $total=0;
    $count=count($_SESSION['panier']['idproduit']);
    for ($i=0; $i <$count ; $i++) { 
        $total+=(int)$_SESSION['panier']['qteProduit'][$i]*(int)$_SESSION['panier']['prixProduit'][$i];
    }
    return $total;
 
    
    }

  // Affiche panier
  function affiche_panier2() { 
    creationPanier();
    //header('location:panier.php');
    $count=count($_SESSION['panier']['idproduit']);  
    echo "<head></head><body><h1 style=font-size:45px;margin-left:203px;margin-top:70px><b>VOTRE PANIER</b><br><span style=font-size:15px;>TOTAL   <b>$".montant_global()."</b></span></h1> <br><br>" ;
      
    echo "<div class=container><div class=row mb-2>   <div class=col-md-8>";
        for ($i=0; $i < $count ; $i++) { 
            $req1 = "SELECT * from photo where idproduit=".$_SESSION['panier']['idproduit'][$i];
        $resultat = execute_requete($req1);
        $produit = $resultat->fetch_assoc();  
                echo "<hr>
                <div class=row no-gutters border border-primary rounded overflow-hidden flex-md-row mb-4 shadow-sm h-md-250 position-relative>
        <div class=col p-4 d-flex flex-column position-static>
          <strong class=d-inline-block mb-2 text-primary>".$_SESSION['panier']['nom'][$i]."</strong>
         
          <p class=card-text mb-auto style=color:red;>".$_SESSION['panier']['prixProduit'][$i]."$</p>
          <p>Quantité : ".$_SESSION['panier']['qteProduit'][$i]."</p>
        </div>
        <div class=col-auto d-none d-lg-block>
        <img style=padding-top:0px;padding-left:0px; src=$produit[photo1] alt = image introuvable width=250px height=200px></text></svg>
        </div>
        </div><hr>
        <br>
        <br>
            
                    
                ";
            }
                echo "</div><div class=col-4><hr>
                <a href=traitement.php?par=valider><button type=submit name=valider class=btn btn-success><b>PAIEMENT</b></button></a>
                <div class=mb-3>
        <div class=pt-4>

          <h3 class=mb-4><b>NOUS ACCEPTONS</b></h3>

          <img class=mr-2 width=60px
            src=https://mdbootstrap.com/wp-content/plugins/woocommerce-gateway-stripe/assets/images/visa.svg
            alt=Visa>
          <img class=mr-2 width=60px
            src=https://mdbootstrap.com/wp-content/plugins/woocommerce-gateway-stripe/assets/images/amex.svg
            alt=American Express>
          <img class=mr-2 width=60px
            src=https://mdbootstrap.com/wp-content/plugins/woocommerce-gateway-stripe/assets/images/mastercard.svg
            alt=Mastercard>
          <img class=mr-2 width=60px
            src=https://mdbootstrap.com/wp-content/plugins/woocommerce/includes/gateways/paypal/assets/images/paypal.png
            alt=PayPal acceptance mark>
        </div><br>
        <a href=panier.php?vider=1><button type=submit name=vider class=btn btn-success><b>VIDER LE PANIER</b></button></a>
      </div>
                
                </div></div>
        </div> <br><br>
        
        " ;
     
        }
        if(isset($_GET["vider"]))
{
    session_destroy();
 


}

       

?>

