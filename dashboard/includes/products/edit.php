

<?php 

include "style/navbar.php" ; 
include "style/sidebar.php" ; 
include "functions/connection.php" ; 

$id = $_GET["id"] ; 

$query = "select * from products where id = $id" ; 
$run = mysqli_query($connection , $query) ; 

$user = mysqli_fetch_assoc($run) ; 

?>


<form class="row g-3" action="functions/products/update.php?id=<?php echo $id ?>" enctype="multipart/form-data" method="post">



  <div class="col-md-4">
    <label for="validationDefault01" class="form-label"> name</label>
    <input type="text" class="form-control" id="validationDefault01" name="name" value=<?php echo $user["name"] ?> >
  </div>





  <div class="col-md-4">
    <label for="validationDefaultUsername" class="form-label">price</label>
    <div class="input-group">

      <input type="text" class="form-control" id="validationDefaultUsername"  aria-describedby="inputGroupPrepend2" name="price" value=<?php echo $user["price"] ?> >
    </div>


  </div>

     <div class="col-md-6">
    <label for="validationDefault03" class="form-label">category</label>
    <input type="text" class="form-control" id="validationDefault03" name="category" value=<?php  echo $user["category"] ?>>
  </div>

  <div class="col-md-6">
    <label for="validationDefault03" class="form-label">sale</label>
    <input type="text" class="form-control" id="validationDefault03" name="sale" value=<?php  echo $user["sale"] ?>>
  </div>



    <div class="col-md-6">
    <label for="validationDefault03" class="form-label">image</label>
    <input type="file" class="form-control" id="validationDefault03" name="img" >
  </div>






  



  <div class="col-12 mt-3">
    <button class="btn btn-primary" type="submit" name="update">Update User</button>
  </div>
</form>




<?php 

include "style/footer.php" ; 

?>