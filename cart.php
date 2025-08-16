<?php

include "style/navbar.php" ; 

?>


<div class="breadcrumbs">
<div class="container">
<div class="row align-items-center">
<div class="col-lg-6 col-md-6 col-12">
<div class="breadcrumbs-content">
<h1 class="page-title">Cart</h1>
</div>
</div>
<div class="col-lg-6 col-md-6 col-12">
<ul class="breadcrumb-nav">
<li><a href="index-2.php"><i class="lni lni-home"></i> Home</a></li>
<li><a href="index-2.php">Shop</a></li>
<li>Cart</li>
</ul>
</div>
</div>
</div>
</div>


<div class="shopping-cart section">
<div class="container">
<div class="cart-list-head">

<div class="cart-list-title">
<div class="row">
<div class="col-lg-1 col-md-1 col-12">
</div>
<div class="col-lg-4 col-md-3 col-12">
<p>Product Name</p>
</div>
<div class="col-lg-2 col-md-2 col-12">
<p>Quantity</p>
</div>
<div class="col-lg-2 col-md-2 col-12">
<p>Subtotal</p>
</div>
<div class="col-lg-2 col-md-2 col-12">
<p>Discount</p>
</div>
<div class="col-lg-1 col-md-2 col-12">
<p>Remove</p>
</div>
</div>
</div>






<?php 

include "functions/connection.php" ; 

$login_id = $_SESSION['login']["id"]  ; 

$query = "select * from cart where `user_id` = '$login_id' " ; 

$run = mysqli_query($connection , $query) ; 

$num = mysqli_num_rows($run) ; 



?>


<!-- --------------------------------------------- -->


<?php 


$totall = 0 ; 

if($num > 0){
   
$cart_item = mysqli_fetch_all($run , MYSQLI_ASSOC) ; 


foreach($cart_item as $key => $value){
    
    $totall = $totall + $value["product_price"] ; 
    
    ?>


<div class="cart-single-list">
<div class="row align-items-center">
<div class="col-lg-1 col-md-1 col-12">
<a href="product-details.php"><img src="dashboard/images/<?php  echo $value['product_image'] ?>" alt="#"></a>
</div>
<div class="col-lg-4 col-md-3 col-12">
<h5 class="product-name"><a href="product-details.php">
<?php  echo $value["product_name"]  ?></a></h5>
<p class="product-des">
<span><em>Type:</em> <?php echo $value["product_category"]  ?></span>
<span><em>Color:</em> Black</span>
</p>
</div>
<div class="col-lg-2 col-md-2 col-12">
<div class="count-input">
<select class="form-control">
<option>1</option>
</select>
</div>
</div>
<div class="col-lg-2 col-md-2 col-12">
<p>$<?php echo $value["product_price"] ?></p>
</div>
<div class="col-lg-2 col-md-2 col-12">
<p>$<?php echo $value["product_sale"] ?></p>
</div>
<div class="col-lg-1 col-md-2 col-12">
<a class="remove-item" href="functions/cart/deleteCart.php?id=<?php echo $value["id"] ?>"><i class="lni lni-close"></i></a>
</div>
</div>
</div>

      
 <?php }}

?>






<!-- --------------------------------------------- -->












</div>
<div class="row">
<div class="col-12">

<div class="total-amount">
<div class="row">
<div class="col-lg-8 col-md-6 col-12">
<div class="left">
<div class="coupon">
 <form action="#" target="_blank">
<input name="Coupon" placeholder="Enter Your Coupon">
<div class="button">
<button class="btn">Apply Coupon</button>
</div>
</form>
</div>
</div>
</div>
<div class="col-lg-4 col-md-6 col-12">
<div class="right">
<ul>
<li>Cart Subtotal<span>$<?php echo $totall ?></span></li>
<li>Shipping<span>Free</span></li>
<li class="last">You Pay<span>$<?php echo $totall ?></span></li>
</ul>
<div class="button">
<a href="checkout.php" class="btn">Checkout</a>
<a href="product-grids.php" class="btn btn-alt">Continue shopping</a>
</div>
</div>
</div>
</div>
</div>

</div>
</div>
</div>
</div>

<?php

include "style/footer.php" ; 

?>