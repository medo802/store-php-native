<form class="row g-3">



  <div class="col-md-4">
    <label for="validationDefault01" class="form-label"> name</label>
    <input type="text" class="form-control" id="validationDefault01" value="Mark" >
  </div>





  <div class="col-md-4">
    <label for="validationDefaultUsername" class="form-label">Email</label>
    <div class="input-group">
      <span class="input-group-text" id="inputGroupPrepend2">@</span>
      <input type="text" class="form-control" id="validationDefaultUsername"  aria-describedby="inputGroupPrepend2" >
    </div>


  </div>
  <div class="col-md-6">
    <label for="validationDefault03" class="form-label">Password</label>
    <input type="text" class="form-control" id="validationDefault03" >
  </div>

  <br>



  <div class="col-md-3 ">
    <label for="validationDefault04"  class="form-label ">role</label>
    <select name="role" class="form-control" id="validationDefault04" >
      <option value="user">user</option>
      <option value="admin">admin</option>
    </select>
  </div>




  <div class="col-md-3 ">
    <label for="validationDefault04" class="form-label">gender</label>
    <select class="form-control" name="gender" id="validationDefault04" >
      <option value="male">male</option>
      <option value="female">female</option>
    </select>
  </div>






  



  <div class="col-12 mt-3">
    <button class="btn btn-primary" type="submit">Add User</button>
  </div>
</form>