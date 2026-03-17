<?php
session_start();
$idproduit = isset($_GET['idproduit']) ? $_GET['idproduit'] : "";
$_SESSION['query'] = $idproduit;
include("header.php");
include("fonction.php");
   
    // definition des informations
$servername = 'localhost';
$username = 'root';
$dbname = 'chaussurechic';
$password = '';    
$conn = new mysqli($servername,$username,$password,$dbname);
if($conn-> connect_error){die("connexion failed".$conn-> connect_error);}
$req = mysqli_query($conn,"SELECT produits.nom,photo.photo1,photo.photo2,photo.photo3,photo.photo4,produits.idproduit,
produits.prix,produits.types,produits.couleur,produits.genre,produits.type,produits.propiete,produits.description,
produits.caracteristique,produits.stock
 FROM produits,photo where produits.idproduit = $idproduit AND produits.idproduit=photo.idproduit;");
 $req2 = mysqli_query($conn,"SELECT taille.taille1,taille.taille2,taille.taille3,taille.taille4
  FROM produits,taille where produits.idproduit = $idproduit AND produits.idproduit=taille.idproduit;");
  $taille1 = '';
  $taille2 = '';
  $taille3 = '';
  $taille4 = '';
while ($row=mysqli_fetch_row($req2)){
    $taille1.= $row[0];
    $taille2.= $row[1];
    $taille3 .= $row[2];
    $taille4 .= $row[3];
    
}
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
        <div style=\"height:60px;margin-top:20px;margin-left:50px;\">
        <pre><a href=\"accueilFrancais.php\" style=\"color:black\"><i class=\"fas fa-long-arrow-alt-left\"></i> <b>ACCUEIL</b></a>  / Fiche / Chaussures</pre>
        
        
";
while ($row=mysqli_fetch_row($req)){
   
    
     $contenu .=
    "
    <h1 style=\"font-size:35px\"><i>$row[0]</i></h1>
    </div><div style=\"margin-left:50px;margin-top:40px\"><div class=\"row\">
    <div class=\"col-md-4\">
    <div class=\"card mb-4 shadow-sm\">
    <img src=\"$row[1]\" class=\"d-block w-100\" alt=\"image introuvable\" width=600 height=500/>
    </div>
    </div>
    

    <div class=\"col-md-4\">
    <div class=\"card mb-4 shadow-sm\">
    <img src=\"$row[2]\" class=\"d-block w-100\" alt=\"image introuvable\" width=500 height=500/>
    </div>
    </div>
    <div class=\"col-md-4\">
    <div class=\" shadow-sm\">
    <p><i>Orignals</i></p>
    <h1 style=\"font-size:30px\"><i>$row[0]</i></h1>
    <p><i>$row[7]</i></p>
    <span style=\"font-size:28px;color:red;\">$row[6] C$</span><br>
    <span><b>CHOISIR LA TAILLE</b></span><br><br>
    <form action=\"panier.php\" method=\"post\">
    <select id=\"inputGr\" class=\"custom-select col-10\" formControlName=\"taille\" style=\"margin-left:0px;\">
                              <option>$taille1</option>
                              <option>$taille2</option>
                              <option>$taille3</option>
                              <option>$taille4</option>
                            </select><br><br>
                            <span><b>CHOISIR VOTRE QUANTITE</b></span><br><br>
                            <select name=\"qte\" id=\"\" class=\"custom-select col-10\" formControlName=\"taille\" style=\"margin-left:0px;\">
                            <option value=\"1\">1</option>
                            <option value=\"2\">2</option>
                            <option value=\"3\">3</option>
                        </select>
    
                            <button type=\"submit\" name=\"ok\" class=\"text-light\"  style=\"margin-top:40px;background-color:black;padding-top:10px;padding-left:20px;padding-bottom:10px;padding-right:65px\">
                            <span style=\"padding-right:25px\"><b>AJOUTER AU PANIER</b></span> <i class=\"fas fa-arrow-right\"></i>
                            </button>
<input type=\"hidden\" name=\"idproduit\" value=\"$row[0]\">
                          
                           
    </form>
    </div>
    </div>

  

  
    <div class=\"col-md-4\">
    <div class=\"card mb-4 shadow-sm\">
    <img src=\"$row[3]\" class=\"d-block w-100\" alt=\"image introuvable\" width=500 height=500/>
    </div>
    </div>
 
    <div class=\"col-md-4\">
    <div class=\"card mb-4 shadow-sm\">
    <img src=\"$row[4]\" class=\"d-block w-100\" alt=\"image introuvable\" width=500 height=500/>
    </div>
    </div>
    <div class=\"col-md-4\">
    <div class=\" shadow-sm\">
    <p style=\"font-size:20px\"><b>DESCRIPTION</b></p>
    <div style=\"width:400px\">$row[12]</div><br><br>
    <p style=\"font-size:20px\"><b>CARACTERISTIQUE</b></p>
    <div style=\"width:400px\">$row[13]</div><br>
    </div>
    </div>
   
  

     ";

    
   }
   $contenu .= "
   </div>
   </div>
   </body>
</html>";
echo $contenu;

?>



<?php
  
include("footerA.php")
?>
