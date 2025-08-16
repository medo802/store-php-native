



<!-- Button trigger modal -->

  <button class="btn btn-primary" style="width: 100%;"  data-bs-toggle="modal" data-bs-target="#exampleModal<?php echo $product["id"] ?>" >Add to Cart</button>


<!-- Modal -->
<div class="modal fade" id="exampleModal<?php echo $product["id"] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel"> cart message </h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <?php echo $product["name"]   ?>  has been added in cart 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
         
      </div>
    </div>
  </div>
</div>






















<a href="functions/cart/addToCart.php?id=<?php echo  $value["id"] ?>" class="btn"><i class="lni lni-cart"></i> Add to Cart</a>