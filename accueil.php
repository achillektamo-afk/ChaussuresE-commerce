<?php
$langue = isset($_GET['langue']) ? $_GET['langue'] : "";
if($langue=="English"){
    header('Location: accueilAnglais.php');
}
else if($langue=="Français"){
    header('Location: accueilFrancais.php');

}
else{
    header('Location: index.php');

}
?>