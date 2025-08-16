<?php 

include 'style/navbar.php' ; 
include 'style/sidebar.php' ; 
include "functions/connection.php" ;



$id = $_GET["id"] ; 



$query = "select * from users where id = $id" ; 


$run = mysqli_query($connection , $query) ; 


$login_role = $_SESSION["login"]["role"] ;  

$user = mysqli_fetch_assoc($run) ; 






?>









<form class="row g-3" action="functions/users/update.php?id=<?php echo $id ?>" method="post">



  <div class="col-md-4">
    <label for="validationDefault01" class="form-label"> name</label>
    <input type="text" class="form-control" id="validationDefault01" value="<?php echo $user["name"]  ?>" name="name" >
  </div>





  <div class="col-md-4">
    <label for="validationDefaultUsername" class="form-label">Email</label>
    <div class="input-group">
      <span class="input-group-text" id="inputGroupPrepend2">@</span>
      <input type="text" class="form-control" id="validationDefaultUsername"  aria-describedby="inputGroupPrepend2"  value="<?php echo $user["email"]  ?>" name="email">
    </div>


  </div>


  <br>



  <div class="col-md-3 ">
    <label for="validationDefault04"  class="form-label ">role</label>
    <select name="role" class="form-control" id="validationDefault04"  >
      <option <?php  if($user["role"] == "user"){ echo "selected ";} ?> value="user" >user</option>
      <option <?php if($user["role"] == "admin"){ echo "selected ";}  ?> value="admin">admin</option>
      <option <?php if($user["role"] == "owner"){ echo "selected ";}  ?> value="owner">owner</option>
    </select>
  </div>




  <div class="col-md-3 ">
    <label for="validationDefault04" class="form-label">gender</label>
    <select class="form-control" name="gender" id="validationDefault04" >
      <option  <?php  if($user["gender"] == "male"){ echo "selected ";}  ?> value="male">male</option>
      <option  <?php if($user["gender"] == "femle"){ echo "selected ";}  ?> value="female">female</option>
    </select>
  </div>






  



  <div class="col-12 mt-3">
    <button class="btn btn-primary" type="submit" name="update">update  User</button>
  </div>
</form>







<?php

include "style/footer.php" ; 


?>