<?php

session_start() ; 
include "../connection.php" ; 



if(isset($_POST["login"])){

    extract($_POST) ; 

    $query = "select * from users where `email` = '$email'" ; 

    $run = mysqli_query($connection , $query) ; 



    if(mysqli_num_rows($run) == 1){
       
        $user = mysqli_fetch_assoc($run) ; 
        $pass_hash = $user["password"] ; 
        $role = $user["role"] ; 

        if(password_verify($password , $pass_hash)){

            if($role == "admin" || $role == "owner" ){
                 
                $_SESSION["login"] = $user ; 

                header("location:../../index.php") ; 
                

            }elseif($role == "user"){
                // ecom
                $_SESSION["login"] = $user ; 
                header("location:../../../index.php") ; 
            }
        }else{
            echo "password not correct " ; 
             header("location:../../login.php") ; 
        }

    }else{
        echo "not found" ; 
        header("location:../../login.php") ; 
    }
}else{

    echo "plase inert on button" ;
}


?>