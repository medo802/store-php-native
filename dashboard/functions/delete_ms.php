<?php 

include "connection.php" ; 

$id = $_GET["id"] ; 


$query = "DELETE FROM `messages` WHERE `id` = $id" ; 

$run = mysqli_query($connection , $query) ; 



if($run){
    header("location:../messages.php") ; 
}










?>