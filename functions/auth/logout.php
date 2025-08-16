<?php 


include "functions/connection.php" ; 

session_start() ; 

unset($_SESSION["login"]) ; 

header("location:../../login.php") ; 

?>



