<?php
   // definition des informations
   $servername = 'localhost';
   $username = 'root';
   $dbname = 'chaussurechic';
   $password = '';
 
       
 
$nom = isset($_POST['nom']) ?  $_POST['nom'] : '';

$conn = new mysqli($servername,$username,$password,$dbname);
    if($conn-> connect_error){die("connexion failed".$conn-> connect_error);}
    
    
    // requete sql
	if (isset($_POST['submit'])){
    

 
$result = mysqli_query($conn, "SELECT * FROM membres  WHERE login = '$_POST[nom]' AND password = '$_POST[motdepasse]'" );
 

        
        
        
$nombre = mysqli_num_rows($result);
if($nombre == 1)
{
    echo "bonjouasdasdasjdiashugdfjagr";

              
             
}


    }



 

 

