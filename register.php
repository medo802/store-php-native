
<?php

include "style/navbar.php" ; 

?>

<div class="breadcrumbs">
<div class="container">
<div class="row align-items-center">
<div class="col-lg-6 col-md-6 col-12">
<div class="breadcrumbs-content">
<h1 class="page-title">Registration</h1>
</div>
</div>
<div class="col-lg-6 col-md-6 col-12">
<ul class="breadcrumb-nav">
<li><a href="index.php"><i class="lni lni-home"></i> Home</a></li>
<li>Registration</li>
</ul>
</div>
</div>
</div>
</div>


<div class="account-login section">
<div class="container">
<div class="row">
<div class="col-lg-6 offset-lg-3 col-md-10 offset-md-1 col-12">
<div class="register-form">
<div class="title">
<h3>No Account? Register</h3>
<p>Registration takes less than a minute but gives you full control over your orders.</p>
</div>
<form class="row" method="post" action="functions/auth/register.php">
<div class="col-sm-6">
<div class="form-group">

 <?php 
     
     if(isset($_SESSION['errors']["name"])){

       $error_name = $_SESSION["errors"]["name"] ; 

       echo "<div class = 'alert alert-danger'> $error_name </div>" ; 
     }
   

 ?>

<label for="reg-fn">Name</label>
<input class="form-control" type="text" id="reg-fn" name="name" >
</div>
</div>
<div class="col-sm-6">
<div class="form-group">


  <?php 
   
    
   
 
 

 ?>


<label for="reg-ln"> Email</label>
<input class="form-control" type="text" id="reg-ln" name="email" >
</div>
</div>
<div class="col-sm-6">
<div class="form-group">


 <?php 
   
   
   

 

 ?>



<label for="reg-email"> Passwoard </label>
<input class="form-control" type="text" id="reg-email" name="password" >
</div>
</div>
<div class="col-sm-6">
<div class="form-group">
<label for="reg-phone"> gender</label>
  <select name="gender" id="" class="form-control">
     <option value="male">male</option>
     <option value="female">female</option>
  </select>
</div>
</div>


<div class="button">
<button class="btn" type="submit" name="rigster">Register</button>
</div>
<p class="outer-link">Already have an account? <a href="login.php" >Login Now</a>
</p>
</form>
</div>
</div>
</div>
</div>
</div>



<?php

include "style/footer.php" ; 

?>

