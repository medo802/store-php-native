<?php 



session_start() ; 
include "../connection.php" ;


if(isset($_POST["add"])){


    extract($_POST) ; 


     $image = $_FILES["img"] ; 
     $image_name = $image["name"] ; 
     $image_tmp = $image["tmp_name"] ; 
     $image_error = $image["error"] ;
    $image_extantion = pathinfo($image_name , PATHINFO_EXTENSION ) ; 
     $ext = ["jpg" , 'jpeg' , "png" ] ; 
       

     
    $errors = [] ; 


    if(empty($name)){
        $errors["name"] = "enter your name" ; 
    }elseif(is_numeric($name)){
        $errors["name"] = "enter your valid name" ; 
    }


      if(empty($category)){
        $errors["category"] = "enter your category" ; 
    }elseif(is_numeric($category)){
        $errors["category"] = "enter your valid name" ; 
    }

  


        if(empty($price)){
        $errors["price"] = "enter your price" ; 
    }elseif(! is_numeric($price)){
        $errors["price"] = "enter your valid price" ; 
    }

     

       if(empty($sale)){
        $errors["sale"] = "enter your sale" ; 
    }elseif(! is_numeric($sale)){
        $errors["sale"] = "enter your valid sale" ; 
    }


     
    if( $image_error !== 0 ){
         
        $errors["img"] = "enter image" ; 
    }elseif( ! in_array($image_extantion , $ext)){
        $errors["img"] = "enter valid image" ; 
    }
      


    if(empty($errors)){
        $image_name = uniqid().".".$image_extantion ; 
        move_uploaded_file($image_tmp , "../../images/$image_name") ; 
        $query = "INSERT INTO `products`
        ( `name`, `price`, `category`, `sale`, `image`) 
        VALUES 
        ('$name','$price','$category','$sale','$image_name')" ; 

         $run = mysqli_query($connection , $query) ; 

         if($run){
            header("location:../../products.php") ;
         }
    }else{
        $_SESSION["errors"] = $errors ; 
        header("location:../../products.php?products=add") ; 
    }


}else{
         header("location:products.php?products=add") ; 
}


?>