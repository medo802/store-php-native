<?php 

include "style/navbar.php" ; 
include "style/sidebar.php" ; 
include 'functions/connection.php' ; 



$query = "select * from users"  ;



$run = mysqli_query($connection , $query) ; 


$num = mysqli_num_rows($run) ; 






?>














<a href="?user=add" class="btn btn-primary">Add user</a>






<div class="container-fluid page-body-wrapper full-page-wrapper ">



<table class="table w-100">
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">role</th>
      <th scope="col">gender</th>
      <th scope="col">Edit / Delete </th>

    </tr>
  </thead>
  <tbody>

      
 <?php if($num  > 0){  


 $users = mysqli_fetch_all($run , MYSQLI_ASSOC) ; 


 foreach($users as $key => $value){


 

?>
  

      
    <tr>
      <td scope="col"> <?php echo ++$key   ?></td>
      <td scope="col"> <?php echo $value["name"]  ?></td>
      <td scope="col"> <?php echo $value["email"]  ?></td>
      <td scope="col"> <?php echo $value["role"]  ?> </td>
      <td scope="col"> <?php echo $value["gender"]  ?></td>
      <td>
        <a href="users.php?user=edit&id=<?php echo $value["id"] ?>" class="btn btn-primary" >edit</a>
        <a href="users.php?user=delete&id=<?php echo $value["id"] ?>" class="btn btn-danger" >delete</a>
      </td>
    </tr>



 <?php }  }   ?>










  </tbody>
</table>


</div>







<?php 

include "style/footer.php" ; 


?>