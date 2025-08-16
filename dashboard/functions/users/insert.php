<?php


session_start() ; 
include "../connection.php" ;


if(isset($_POST["add"])){


    extract($_POST) ; 
     
    $errors = [] ; 


    if(empty($name)){
        $errors["name"] = "enter your name" ; 
    }elseif(is_numeric($name)){
        $errors["name"] = "enter your valid name" ; 
    }elseif(strlen($name) < 2){
        $errors["name"] = "enter your valid name" ; 

    }


       if(empty($email)){
        $errors["email"] = "enter your email" ; 
    }elseif(is_numeric($email)){
        $errors["email"] = "enter your valid email" ; 
    }elseif(strlen($email) < 2){
        $errors["email"] = "enter your valid email" ; 
    }elseif( ! filter_var($email , FILTER_VALIDATE_EMAIL)){
        $errors["email"] = "enter your valid email" ; 
    } 




     if(empty($password)){
        $errors["password"] = "enter your password" ; 
    }elseif(strlen($password) < 2){
        $errors["password"] = "enter your valid name" ; 

    }


    $roles = ["user" , "admin" , "owner"] ; 
     


       if(empty($role)){
        $errors["role"] = "enter your role" ; 
    }elseif(is_numeric($role)){
        $errors["role"] = "enter your valid role" ; 
    }elseif(strlen($role) < 2){
        $errors["role"] = "enter your valid role" ; 

    }elseif( ! in_array($role , $roles)){
        $errors["role"] = "enter your valid role" ; 
    }

    


     $gen = ["male" , "female" ] ; 
     


       if(empty($gender)){
        $errors["gender"] = "enter your gender" ; 
    }elseif(is_numeric($gender)){
        $errors["gender"] = "enter your valid gender" ; 
    }elseif(strlen($gender) < 2){
        $errors["gender"] = "enter your valid gender" ; 

    }elseif( ! in_array($gender , $gen)){
        $errors["gender"] = "enter your valid gender" ; 
    }

     


    if(empty($errors)){
       
        $password = password_hash($password , PASSWORD_DEFAULT) ; 

      $query = "INSERT INTO `users`
      ( `name`, `email`, `password`, `role`, `gender`)
       VALUES
        ('$name','$email','$password','$role','$gender')" ;
        
        
        $run = mysqli_query($connection , $query) ; 


        if($run){
             
            header("location:../../users.php") ; 
        }


    }else{
        $_SESSION["errors"] = $errors ;
        header("location:user.php?user=add") ; 
    }
  
  

}else{  

      header("location:../../users.php?user=add") ; 
}


?>