<?php 

include 'style/navbar.php' ; 
include "style/sidebar.php" ; 
include "functions/connection.php" ; 

$query = "select * from messages " ; 
$run = mysqli_query($connection , $query) ;  





?>





  




<div class="container-fluid page-body-wrapper full-page-wrapper ">



<table class="table w-100">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">name</th>
      <th scope="col">email</th>
      <th scope="col">phone</th>
      <th scope="col">message</th>
      <th scope="col">status</th>
      <th scope="col">delete</th>
    </tr>
  </thead>
  <tbody>
     

    <?php 
     
     if($run){

    $messages = mysqli_fetch_all($run , MYSQLI_ASSOC) ; 


    foreach($messages as $key => $value){
        


?>
 
    <tr>
      <td scope="col"><?php echo  ++$key  ?></td>
      <td scope="col"> <?php echo $value["name"]  ?> </td>
      <td scope="col">  <?php echo $value["email"]  ?>  </td>
      <td scope="col"> <?php echo $value["phone"]  ?>  </td>
      <td scope="col" class="_td">





       <!-- Button trigger modal -->
<button type="button" class="btn btn-primary _view" data-toggle="modal" data-target="#exampleModal<?php echo $value["id"] ?>" id_attr=<?php echo $value["id"] ?>>
   read a message
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal<?php echo $value["id"] ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <?php  echo $value["message"] ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>







      </td>
      <td scope="col"> <?php 
          
          if($value["status"]== "1"){
            echo "read" ; 
          }else{
            echo "unread" ; 

          }
        
      ?> </td>
      <td scope="col"><a href="functions/delete_ms.php?id=<?php echo $value['id'] ?>" class="btn btn-danger">delete</a></td>
     
    </tr>


    <?php } }  ?>



  </tbody>
</table>


</div>















<?php 


include "style/footer.php" ; 

?>