<script>


$("._form").submit(function(e){

    e.preventDefault() ; 


    let name = $("._name").val() ; 
    let phone = $("._phone").val() ; 
    let email = $("._email").val() ; 
    let message = $("._message").val() ;
    
    
   if(! name){
    $("._name").attr('placeholder' , "enter your name") ;  
   }

    
    if(! phone){
    $("._phone").attr('placeholder' , "enter your phone") ;  
   }
    

 if(! email){
    $("._email").attr('placeholder' , "enter your email") ;  
   }


   if(! message){
    $("._message").attr('placeholder' , "enter your message") ;  
   }




     if(name && email && phone && message){
        
        $.post("functions/add_ms.php" , {

            name : name , 
            email : email , 
            phone : phone , 
            message : message , 
        }, function(data){
           $("._ms").html(data) ; 
            
            setTimeout(()=>{
                  $("._name").val("") ;
                  $("._email").val("") ;
                  $("._phone").val("") ;
                  $("._message").val("") ;
                   
                  $("._ms").css("display" , "none") ; 
            }, 2000)
 

        });

     }



})

</script>