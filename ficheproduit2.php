<?php
$idproduit = isset($_GET['idproduit']) ? $_GET['idproduit'] : "";
include("header.php");
include("fonction.php");
   
    // definition des informations
$servername = 'localhost';
$username = 'root';
$dbname = 'chaussurechic';
$password = '';    
$conn = new mysqli($servername,$username,$password,$dbname);
if($conn-> connect_error){die("connexion failed".$conn-> connect_error);}
$req = mysqli_query($conn,"SELECT produits.nom,photo.photo1,photo.photo2,photo.photo3,photo.photo4,produits.idproduit,produits.prix FROM produits,photo where produits.idproduit = $idproduit AND produits.idproduit=photo.idproduit;");

$contenu = "";
$contenu .= "<! DOCTYPE html>
<html>
    <head>
    <title>Homme</title>
    <link rel=\"shortcut icon\" href=\"logo.png\">
        
        <meta name=\"viewport\" content=\"width=width-device, initial-scale=1\">
        <script src=\"https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js\"></script>
        <link rel=\"stylesheet\" href=\"https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css\" integrity=\"sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm\" crossorigin=\"anonymous\">
        <script src=\"https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js\" integrity=\"sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl\" crossorigin=\"anonymous\"></script>
        <link rel=\"stylesheet\" href=\"https://fonts.googleapis.com/css?family=Sofia\">
        <link href=\"album.css\" rel=\"stylesheet\">
   
    
 
   
		<!-- pour mettre les icones -->
		<link rel=\"stylesheet\" href=\"https://use.fontawesome.com/releases/v5.7.0/css/all.css\" integrity=\"sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ\" crossorigin=\"anonymous\">
    </head>
    <body>
        <div style=\"height:60px;margin-top:40px;margin-left:50px\">
        <pre><a href=\"accueilFrancais.php\" style=\"color:black\"><i class=\"fas fa-long-arrow-alt-left\"></i> <b>RETOUR</b></a>  Accueil / Hommes / Chaussures</pre>
        

        </div>
        <div style=\"height:70px;margin-left:50px\">
        <h1 style=\"font-size:40px\">CHAUSSURES HOMMES</h1>
        </div><div class=\"row\">
";
while ($row=mysqli_fetch_row($req)){
   
    
     $contenu .=
    "
    <div class=\"col-md-3\">
    <div class=\"card mb-3 shadow-sm\">
    <img src=\"$row[1]\" class=\"d-block w-100\" alt=\"image introuvable\" width=500 height=400/>
    </div>
    </div>

    <div class=\"col-md-3\">
    <div class=\"card mb-4 shadow-sm\">
    <img src=\"$row[2]\" class=\"d-block w-100\" alt=\"image introuvable\" width=500 height=400/>
    </div>
    </div>
  
    <div class=\"col-md-3\">
    <div class=\"card mb-4 shadow-sm\">
    <img src=\"$row[3]\" class=\"d-block w-100\" alt=\"image introuvable\" width=500 height=400/>
    </div>
    </div>
 
    <div class=\"col-md-3\">
    <div class=\"card mb-4 shadow-sm\">
    <img src=\"$row[4]\" class=\"d-block w-100\" alt=\"image introuvable\" width=500 height=400/>
    </div>
    </div>
  

     ";

    
   }
   $contenu .= "</div>
   </body>
</html>";
echo $contenu;
?>



<?php
include("footerA.php")
?>

