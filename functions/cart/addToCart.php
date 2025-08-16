<?php 

include "../connection.php"; 
session_start(); 

$id = $_GET["id"]; 

$query = "SELECT * FROM products WHERE `id` = '$id'"; 
$run   = mysqli_query($connection, $query); 
$product = mysqli_fetch_assoc($run); 

if (isset($_SESSION["login"])) {
    $userName = $_SESSION["login"]["name"]; 
    $user_id  = $_SESSION["login"]["id"]; 

    $name     = $product["name"];
    $price    = $product["price"];
    $sale     = $product["sale"];
    $category = $product["category"];
    $image    = $product["image"];

    
    $check = "SELECT * FROM cart WHERE user_id = '$user_id' AND product_name = '$name'";
    $checkRun = mysqli_query($connection, $check);

    if (mysqli_num_rows($checkRun) > 0) {
        
        $_SESSION['error'] = "المنتج موجود بالفعل في السلة ✅";
        header("location:../../index.php"); 
        exit;
    } else {
      
        $q = "INSERT INTO `cart`
        (`username`, `product_name`, `product_price`, `product_sale`, `product_category`, `product_image`, `user_id`) 
        VALUES 
        ('$userName','$name','$price','$sale','$category','$image','$user_id')"; 

        $r = mysqli_query($connection, $q); 

        if ($r) {
            $_SESSION['success'] = "تمت إضافة المنتج بنجاح 🛒";
            header("location:../../index.php"); 
        } else {
            $_SESSION['error'] = "حدث خطأ أثناء إضافة المنتج ❌";
            header("location:../../product-details.php?id=$id"); 
        }
    }
}

?>
