<?php 


include "connection.php" ; 

$id = $_POST["id"] ; 



$query = "UPDATE `messages` SET `status`='1' WHERE `id` = $id" ; 


$run = mysqli_query($connection , $query) ; 



?>