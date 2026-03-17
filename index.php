
<?php
$contenu = "";

$contenu .="<! DOCTYPE html>
<html>
    <head>
        
        <meta name=\"viewport\" content=\"width=width-device, initial-scale=1\">
        <script src=\"https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js\"></script>
        <link rel=\"stylesheet\" href=\"https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css\" integrity=\"sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm\" crossorigin=\"anonymous\">
        <script src=\"https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js\" integrity=\"sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl\" crossorigin=\"anonymous\"></script>
        <link rel=\"stylesheet\" href=\"https://fonts.googleapis.com/css?family=Sofia\">
    <style>
        
    body {
        color:black;
        background-color:white;
        background-image:url(\"52.jpg\");
    
    }
    h1{font-family: \"Sofia\";
    
    
    }
    h3{
    font-family: \"Sofia\";
    
    }

    </style>    
    </head>
    
    <body>
        <div class=\"container pt-3\">
            <form action=\"index.php\" method=\"POST\">
            <div class=\"row\">
            
                <div class=\"col-6\">
                    <h1 class=\"text-left text-light font-weight-bold\">KBS MARKET <h1><br>
                    <div style=\"margin-top:50px\">
                        <div class=\"form-group\">
                        <select  class=\"form-control col-7 text-secondary font-italic\" id=\"langue\" name=\"langue\">
                            <option>English</option>
                            <option>Français</option>
                          
                        </select>
                        </div>
                        </div>
                </div>
                <div class=\"col-6\">
                     <h3 class=\"text-right text-light  font-weight-lighter\">The Official Store <br> Kemkoum and Sangare</h3>
                    <div style=\"margin-top:85px;margin-left:200px\">
                        <div class=\"form-group\">
                        <select class=\"form-control text-secondary font-italic\" id=\"pays\" name=\"pays\">
                          <option>CANADA</option>
                          <option>MALI</option>
                          <option>CAMEROUN</option>
                        </select>
                      </div>
                    </div>
                </div>
            </div>
            <div class=\"col-11\"  style=\"margin-left:370px\">       
               <input type=\"submit\" value=\"GO\" class=\"btn btn-warning btn-lg text-light col-4 font-weight-bold\">
            </div> 
      </form>
     </div>
    </body>
    
</html>
";
if(isset($_COOKIE['langue'])){
    header('Location: accueil.php?langue='.$_COOKIE["langue"]);
 


}
else{
    echo $contenu;
    if (isset($_POST['langue'])){
        setcookie('langue',$_POST['langue'] , time() + 60*24*30);
        header('Location: accueil.php');
    
    }
       
    
}

?>