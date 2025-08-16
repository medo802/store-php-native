<?php


   session_start() ; 

   extract($_POST) ; 
   $id = $_GET["id"] ;
   
   include "../connection.php" ; 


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

     
    $productQuery = "SELECT image FROM products WHERE id = $id";
$productResult = mysqli_query($connection, $productQuery);
$productData = mysqli_fetch_assoc($productResult);
$oldImage = $productData["image"];


    if($_FILES["img"]["error"] ==0){

        $image = $_FILES["img"] ; 
        $image_name = $image['name'] ;
        $image_extantion = pathinfo($image_name , PATHINFO_EXTENSION) ; 
        $tmp = $image["tmp_name"] ;
        $ext = ["jpg" , "png" , "jpeg"] ; 
        $error = $image["error"] ; 



        if(! in_array($image_extantion , $ext)){
            $errors["img"] = "enter valid name" ; 
        }


        if(empty($errors)){
            $image_name = uniqid().".".$image_extantion ; 
            $query = "UPDATE `products` SET 
            `name`='$name',
            `price`='$price',
            `category` = '$category', 
            `sale`='$sale' ,
            `image`= '$image_name' WHERE id = $id " ; 

            $run = mysqli_query($connection , $query) ; 

            if($run){

                 if(!empty($oldImage) && file_exists("../../images/$oldImage")){
                unlink("../../images/$oldImage");
            }
                move_uploaded_file($tmp , "../../images/$image_name") ; 
                
                header("location:../../products.php") ; 

            }else{
                header("location:../../products.php?products=edit&id=$id") ; 
            }
        }else{
                header("location:../../products.php?products=edit&id=$id") ; 
        }
    }else{

       


        
        if(empty($errors)){
          
            $query = "UPDATE `products` SET 
            `name`='$name',
            `price`='$price',
            `category`='$category',
            `sale`='$sale'
             WHERE id = '$id'" ; 

            $run = mysqli_query($connection , $query) ; 

            if($run){
                header("location:../../products.php") ; 

            }else{
                header("location:../../products.php?products=edit&id=$id") ; 
            }
        }else{
                header("location:../../products.php?products=edit&id=$id") ; 
        }

       


    }

?>