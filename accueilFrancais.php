<?php
include ("header.php");
include("fonction.php");
   
    // definition des informations
$servername = 'localhost';
$username = 'root';
$dbname = 'chaussurechic';
$password = '';    
$conn = new mysqli($servername,$username,$password,$dbname);
if($conn-> connect_error){die("connexion failed".$conn-> connect_error);}
$req = mysqli_query($conn,"SELECT produits.nom,photo.photo3,produits.idproduit FROM produits,photo where produits.idproduit=photo.idproduit AND produits.genre='E' limit 4;");

$contenu = "";
$contenu .= "<! DOCTYPE html>
<html>
    <head>
    <title>KBS MARKET</title>
    <link rel=\"shortcut icon\" href=\"logo.png\">
        
        <meta name=\"viewport\" content=\"width=width-device, initial-scale=1\">
        <script src=\"https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js\"></script>
        <link rel=\"stylesheet\" href=\"https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css\" integrity=\"sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm\" crossorigin=\"anonymous\">
        <script src=\"https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js\" integrity=\"sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl\" crossorigin=\"anonymous\"></script>
        <link rel=\"stylesheet\" href=\"https://fonts.googleapis.com/css?family=Sofia\">
        <link rel =\"stylesheet\" type=\"text/css\" href=\"css/style.css\">
        <link href=\"album.css\" rel=\"stylesheet\">
    
 
   
		<!-- pour mettre les icones -->
		<link rel=\"stylesheet\" href=\"https://use.fontawesome.com/releases/v5.7.0/css/all.css\" integrity=\"sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ\" crossorigin=\"anonymous\">
    </head>
    <body>
    <div style=\"height:550px;width:100%;background-image: url('11.jpg'); margin-top:0px\">
    <h1 style=\"padding-left:90px;padding-top:200px;color:white;font-size:55px;\">PROFITEZ DE NOEL</h1>
    <h5 style=\"padding-left:90px;padding-top:0px;padding-bottom:10px;color:white;font-size:34px;font-weight: lighter;\">SNEAKERS À MOINDRE COUT</h5>
    <a href=\"homme.php\" style=\"margin-left:90px;margin-top:30px;font-weight: bold;padding:10px;background-color:white;color:black;\">POUR HOMME</a>
    <a href=\"femme.php\" style=\"margin-left:20px;margin-top:30px;font-weight: bold;padding:10px;background-color:white;color:black\">POUR FEMME</a>
    <a href=\"enfant.php\" style=\"margin-left:20px;margin-top:30px;font-weight: bold;padding:10px;background-color:white;color:black\">POUR ENFANT</a>
    </div>
    <div class=\"pont\" style=\"height:20px;width:100%;margin-top:0px;background-color: white;\">
    </div>
    <div style=\"height:480px;width:100%;background-image: url('1.jpg'); margin-top:16px\">
    <h2 style=\"padding-left:90px;padding-top:150px;color:black;font-size:50px;\">PROFITEZ DES NEWS</h2>
    <h5 style=\"padding-left:90px;padding-top:0px;font-size:30px;font-weight: lighter;padding-bottom:15px\">SNEAKERS À MOINDRE COUT</h5>
    <a href=\"sports.php\" style=\"margin-left:90px;margin-top:30px;font-weight: bold;padding:15px;background-color:black;color:white\">MAGASINER MAINTENANT</a>
    </div><br>
   
   <h2 class=\"text-center\" style=\"margin-toFp:20px;margin-bottom:20px;font-size:30px;font-weight:bolder;\">LE MEILLEUR DE KBS MARKET</h2><br>
   <div class=\"row\">";


   while ($row=mysqli_fetch_row($req)){
   
    $contenu .=
    "
    <div class=\"col-md-3\">
    <div class=\"card mb-4 shadow-sm\">
     <img src=\"$row[1]\" alt=\"image introuvable\" width=356 height=350/></text>
      <div class=\"card-body\">
        <p class=\"card-text\"><b>$row[0]</b></p>
        <div class=\"d-flex justify-content-between align-items-center\">
          <div class=\"btn-group\">
          <a href=\"ficheproduit.php?idproduit=$row[2]\" style=\"padding:13px;background-color:green;color:white;margin-right:60px\">voir plus</a>
        
          </div>
          <small class=\"text-muted\">illimité</small>
        </div>
      </div>
    </div>
  </div>

     ";

    
   }


   $contenu .= "</div><br>
   <div></div>
   <div style=\"height:550px;background-color:#F2F2F2;padding-top:85px\">
   <div class=\"container pt-3\">
   <div class=\"row\">
    <div class=\"col-6\">
    <p style=\"font-weight:bold\">HISTOIRES, STYLE ET ARTICLES DE SPORT : KBS MARKET DEPUIS 2019</p>
        <p>Avec le sport, nous avons le pouvoir de changer des vies. Le sport nous tient en forme. Il nous garde conscient. Il nous rassemble. Les athlètes nous inspirent. Ils nous aident à nous lever et agir. Et les articles de sport dotés des plus récentes technologies nous aident à battre nos propres records, adidas étant la marques des coureurs, des joueurs de basket, des enfants du soccer, des amateurs de conditionnement, des yogis... Même des randonneurs du dimanche qui fuient la ville. Les trois bandes sont partout et en tous lieux. Dans le sport. Dans la musique. Dans tous les passages de la vie. Avant le coup de sifflet, pendant la course et à la ligne d'arrivée. Nous sommes là pour soutenir les créateurs. Pour rehausser leur jeu. Pour leur faire vivre leur vie. Et pour changer le monde.
        
        </p>
    </div>
    <div class=\"col-6\">
    <p style=\"font-weight:bold\">VÊTEMENT D'ENTRAÎNEMENT POUR TOUT SPORT</p>
    <p>Les designs adidas s'adressent à tous les athlètes. Aux créateurs qui adorent faire évoluer le sport. À ceux qui refusent les conventions, qui changent les règles et les réécrivent. Pour les changer à nouveau. Nous concevons des vêtements sport qui font bouger, gagner et vivre la vie au maximum. Nous créons des soutiens-gorge et des leggings pour les athlètes féminines qui jouent aussi dur que les hommes. Nous concevons, nous innovons et nous nous y remettons. Nous testons les nouvelles technologies dans le feu de l'action. Sur le terrain, la piste, le court et en piscine. Nous nous inspirons des vêtements d'entraînement rétro pour créer de nouveaux incontournables de la mode urbaine. Des survêtements NMD jusqu'aux Firebird. Des Stan Smith jusqu'aux Superstar. Les modèles sport classiques reprennent vie dans la rue et sur les scènes du monde entier.</p>
    </div>
   </div>
   </div>
   </div>

   <!-- <div class=\"article-consulte\">
   </div> -->
  
    </body>
</html>";
   echo $contenu;
?>



<?php
include("footerA.php")
?>
