
<?php

$connection = mysqli_connect("localhost" , "root" , "" , "project") ; 


$id = $_GET["id"] ; 


$query = "DELETE FROM `users` WHERE `id` = $id" ; 
$run = mysqli_query($connection , $query) ; 



if($run){
    header("location:users.php") ; 
}
?>