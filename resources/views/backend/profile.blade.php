@extends('backend.layouts.app')
@section('title', 'Profile');
@section('content')

  <!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar  ">
  <div class="layout-container">

<!-- Menu -->


<!-- / Menu -->

    

    <!-- Layout container -->
    <div class="layout-page">
      
      



<!-- Navbar -->

  

  
<!-- / Navbar -->

      

      <!-- Content wrapper -->
      <div class="content-wrapper">

        <!-- Content -->
        
<div class="container-xxl flex-grow-1 container-p-y">            
<div class="row">
  <div class="card">
  <div class="card-header">
    Profile
  </div>
  <div class="card-body">  
    <form>
  <div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input type="text" class="form-control" value="{{$user->name}}" id="name" aria-describedby="namelHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Email address</label>
    <input type="email" class="form-control" id="exampleInputEmail1" value={{$user->email}} aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">New Password</label>
    <input type="password" class="form-control" id="exampleInputPassword1">
  </div>
    <div class="mb-3">
    <label for="exampleInputConfirmPassword" class="form-label">Confirm Password</label>
    <input type="password" class="form-control" id="exampleInputConfirmPassword">
  </div>
  <div class="mb-3">
  <label for="avatar" class="form-label">Avatar</label>
  <input class="form-control" type="file" id="formFile">
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
  </div>
</div>
</div>

            
          </div>
          <!-- / Content -->
@endsection
          
          

