
<?php

$time = date("d/m/Y");
$time2 = serialize($time);
setcookie("date", $time2, time() + 60*30);
echo $_COOKIE['date'];  



?>
