
<?php
include("header.php");?>

<! DOCTYPE html>
<html>
    <head>
        
        <meta name="viewport" control="width=width-device, initial-scale=1">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
        
    </head>
    <body>
        <div class="container pt-3">
        <h1><b>SE CONNECTER</b></h1>
        <form action="connection.php" method="post">
 

  <div class="container">
    <label for="uname"><b>Username</b></label>
    <input type="text" placeholder="Enter Username" name="nom" required>

    <label for="psw"><b>Password</b></label>
    <input type="password" placeholder="Enter Password" name="motdepasse" required>

    <button type="submit" name="submit">Login</button>
    <label>
      <input type="checkbox" checked="checked" name="remember"> Remember me
    </label>
  </div>

</form> 
     
       </div> 
    </body>

    </html>
    <?php
    if (isset($_POST['submit'])){
        echo "<p align= center><b>BIENVENU  SUR KBS MARKET MONSIEUR <span style=color:red>".$_POST['nom']."</span></b><br>Participe au programme d'adhésion Creators Club d'kbs market:

        Obtiens un accès immédiat à toutes les récompenses de niveau Challenger
        Mérite un accès aux produits en édition limitée
        Monte de niveaux pour avoir un accès exclusif à des événements de sport, de yoga et de musique
        Reçois nos meilleures offres spéciales et promotions
    
    Inscris-toi maintenant et commence à accumuler des points pour accéder à d'autres niveaux et récompenses. L'heure est venue de débloquer le meilleur d'kbs market.</p>";
    }
include("footerA.php")
?>