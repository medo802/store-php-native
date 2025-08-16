


<div class="container-fluid page-body-wrapper full-page-wrapper ">



<table class="table w-50">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">name</th>
      <th scope="col">email</th>
      <th scope="col">phone</th>
      <th scope="col">address</th>
      <th scope="col">role</th>

      <th> Edit / delete </th>
    </tr>
  </thead>
  <tbody>

 
    <tr>
      <td scope="col"></td>
      <td scope="col"></td>
      <td scope="col"></td>
      <td scope="col"></td>
      <td scope="col"></td>
      <td scope="col"></td>
      <td>
        <a href="" class="btn btn-primary" >edit</a>
        <a href="" class="btn btn-danger" >delete</a>
      </td>
    </tr>




  </tbody>
</table>


</div>












<!-- ================================ -->










<form action="" method="post" >

    <div class="mb-3">
        <label for="exampleInputEmail1" class="form-label">Name</label>
        <input type="text" name="name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
      </div>


    <div class="mb-3">
      <label for="exampleInputEmail1" class="form-label">Email address</label>
      <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp"> 
    </div>

    <div class="mb-3">
      <label for="exampleInputPassword1" class="form-label">Password</label>
      <input type="password" name="password" class="form-control" id="exampleInputPassword1">
    </div>



    <select name="gender" class="form-select" aria-label="Default select example">
        <option value="1">male</option>
        <option value="0">female</option>
      </select>




      
    <div class="mb-1 form-check ">
      <input type="checkbox" value="" name="permission[]" class="form-check-input" id="exampleCheck1">
      <label class="form-check-label" for="exampleCheck1"></label>
    </div>

    



    
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>