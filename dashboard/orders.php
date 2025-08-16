<?php 

include "style/navbar.php" ; 
include 'style/sidebar.php' ; 

include "functions/connection.php" ; 

$query = "SELECT * FROM `cart`" ; 

$run = mysqli_query($connection , $query) ; 

$orders = mysqli_fetch_all($run , MYSQLI_ASSOC) ; 


?>









<div class="container-fluid page-body-wrapper full-page-wrapper ">



<table class="table w-100">
  <thead>
    <tr>
      <th scope="col">Order_id</th>
      <th scope="col">User Name</th>
      <th scope="col">Product Name</th>
      <th scope="col">Product Price</th>
      <th scope="col">Product sale</th>
      <th scope="col">Product Category </th>
      <th scope="col">Product images </th>
      <th scope="col">User id</th>
      <th>  Done </th>
    </tr>
  </thead>
  <tbody>
    
  <?php 
   
   foreach($orders as $key => $value){ ?>

    
          
      <tr>
      <td scope="col"> <?php echo $value["id"] ?></td>
      <td scope="col"><?php echo $value["username"] ?></td>
      <td scope="col"><?php echo $value["product_name"] ?></td>
      <td scope="col">$ <?php echo $value["product_price"] ?></td>
      <td scope="col"><?php echo $value["product_sale"] ?>%</td>
      <td scope="col"><?php echo $value["product_category"] ?>%</td>
      <td scope="col"> <img src="images/<?php echo $value["product_image"] ?>" width="100px" height="100px" ></td>
      <td scope="col"><?php echo $value["user_id"] ?></td>
      <td scope="col"> <a href="" class="btn btn-success"> Done</a> </td>
     
    </tr>


   

  <?php   } ?>
  
    




  </tbody>
</table>


</div>




















<?php 

include "style/footer.php" ; 


?>