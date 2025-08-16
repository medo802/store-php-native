<?php 

include "../connection.php" ;
$id = $_GET["id"] ; 
$query = "delete  from cart where id = $id" ; 

$run = mysqli_query($connection , $query) ; 


if($run){
    header("location:../../index.php") ;
}
?>