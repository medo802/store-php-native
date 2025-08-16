
<?php 

include "style/navbar.php" ; 
include "style/sidebar.php" ; 
include 'functions/connection.php'; 



$query = "select * from products " ; 

$run = mysqli_query($connection , $query) ; 

$num = mysqli_num_rows($run) ; 




?>







<a href="?products=add" class="btn btn-primary"> Add product </a>







<div class="container-fluid page-body-wrapper full-page-wrapper ">



<table class="table w-100">
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">name</th>
      <th scope="col">price</th>
      <th scope="col">category</th>
      <th scope="col">sale</th>
      <th scope="col">image</th>
      <th> Edit / Delete </th>
    </tr>
  </thead>
  <tbody>
      
       
    <?php 
    
    if($num > 0){

        $users = mysqli_fetch_all($run , MYSQLI_ASSOC) ; 
           
    
        
        foreach($users as $key => $value){        
        
        ?>
         
         
    


 
    <tr>
      <td scope="col"><?php echo ++$key  ?></td>
      <td scope="col"> <?php echo $value["name"]  ?></td>
      <td scope="col"> <?php echo $value["price"] ?></td>
      <td scope="col"> <?php echo $value["category"] ?></td>
      <td scope="col"><?php echo $value["sale"] ?></td>
      <td scope="col"> <img src="images/<?php echo $value["image"]  ?>" width="80px" height="80px"> </td>
      <td>
        <a href="products.php?products=edit&id=<?php echo $value["id"] ?>" class="btn btn-primary" >edit</a>
        <a href="products.php?products=delete&id=<?php echo $value["id"] ?>" class="btn btn-danger" >delete</a>
      </td>
    </tr>
     
    <?php  } } ?> 



  </tbody>
</table>


</div>












<?php 

include "style/footer.php" ; 

?>