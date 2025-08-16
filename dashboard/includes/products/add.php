
<?php
include "style/navbar.php" ; 
include "style/sidebar.php" ; 



?>







<form class="row g-3" action="functions/products/insert.php" enctype="multipart/form-data" method="post">



  <div class="col-md-4">
    <?php

     if(isset($_SESSION["errors"]["name"])){?>
        
        <div class="alert alert-danger"> <?php echo $_SESSION["errors"]["name"] ;   ?></div>
            
   <?php  }  ?>


   <?php unset($_SESSION["errors"]["name"]) ?>
 

    <label for="validationDefault01" class="form-label"> Product Name </label>
    <input type="text" class="form-control" id="validationDefault01"  name="name" >
  </div>





  <div class="col-md-4">

         <?php

     if(isset($_SESSION["errors"]["price"])){?>
        
        <div class="alert alert-danger"> <?php echo $_SESSION["errors"]["price"] ;   ?></div>
            
   <?php  }  ?>


   <?php unset($_SESSION["errors"]["price"]) ?>

    <label for="validationDefaultUsername" class="form-label">Product Price </label>
    <div class="input-group">
      <input type="text" class="form-control" id="validationDefaultUsername"  aria-describedby="inputGroupPrepend2" name="price" >
    </div>


  </div>

    
    <!--  -->
    
      
     <div class="col-md-6">

      <?php

     if(isset($_SESSION["errors"]["category"])){?>
        
        <div class="alert alert-danger"> <?php echo $_SESSION["errors"]["category"] ;   ?></div>
            
   <?php  }  ?>


   <?php unset($_SESSION["errors"]["category"]) ?>
    <label for="validationDefault03" class="form-label">Product category</label>
    <input type="text" class="form-control" id="validationDefault03" name="category" >
  </div>


   
  <!--  -->



  <div class="col-md-6">

      <?php

     if(isset($_SESSION["errors"]["sale"])){?>
        
        <div class="alert alert-danger"> <?php echo $_SESSION["errors"]["sale"] ;   ?></div>
            
   <?php  }  ?>


   <?php unset($_SESSION["errors"]["sale"]) ?>
    <label for="validationDefault03" class="form-label">Product Sale</label>
    <input type="text" class="form-control" id="validationDefault03" name="sale" >
  </div>



     <div class="col-md-6">
            <?php

     if(isset($_SESSION["errors"]["img"])){?>
        
        <div class="alert alert-danger"> <?php echo $_SESSION["errors"]["img"] ;   ?></div>
            
   <?php  }  ?>


   <?php unset($_SESSION["errors"]["img"]) ?>
    <label for="validationDefault03" class="form-label">Product image</label>
    <input type="file" class="form-control" id="validationDefault03" name="img" >
  </div>








  



  <div class="col-12 mt-3">
    <button class="btn btn-primary" type="submit" name="add" >Add Product </button>
  </div>
</form>



<?php 

include "style/footer.php" ; 

?>