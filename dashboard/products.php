









<?php 





if(! isset($_GET["products"])){
    
    include "includes/products/view.php" ; 
}elseif($_GET["products"]== "add"){
    include "includes/products/add.php" ; 
}elseif($_GET["products"] == "edit"){
    include "includes/products/edit.php" ; 
}elseif($_GET["products"]== "delete"){
    include "functions/products/delete.php" ; 
}


?>
















