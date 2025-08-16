<?php 




if(! isset($_GET["user"])){
    include "includes/users/view.php" ; 
}elseif($_GET["user"] == "add"){
    include "includes/users/add.php" ; 
}elseif($_GET["user"]== "edit"){
    include "includes/users/edit.php" ; 
}elseif($_GET["user"]== "delete"){
    include "functions/users/delete.php" ; 
}


?>