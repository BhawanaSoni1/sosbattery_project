@extends('backend.layouts.app')
@section('content')

  <!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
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
     <h5>Customers</h5>
  </div>
  <div class="card-body">
    <table class="table">
  <thead>
    <tr>
      <th scope="col">S.No</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Mobile No.</th>
      <th scope="col">User Type</th>
      <th scope="col">Is approve</th>
      <th scope="col">Operations</th>
    </tr>
  </thead>
  <tbody class="table-group-divider">
    @foreach($customers as $customer)
    <tr>
      <th scope="row">{{$customer->id}}</th>
      <td>{{$customer->name}}</td>
      <td>{{$customer->email}}</td>
      <td>{{$customer->mobile_no}}</td>
      <td>{{$customer->user_type}}</td>
      <td>
        <div class="form-check form-switch">
        <input class="form-check-input toggle-status" type="checkbox" name="is_approve"  data-id="{{ $customer->id }}" value="0" role="switch" id="isApprove{{$customer->id}}" {{$customer->is_approve == 1 ? 'checked' : ''}}>
        <label class="form-check-label" for=""></label>
        </div>
      </td>
      <td>
        <a>View</a>
        <a>Edit</a>
      </td>
    </tr> 
    @endforeach
  </tbody>
</table>
  </div>
</div>
</div>           
</div>
          <!-- / Content -->
@endsection

{{-- Ajax --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function() {
$('.toggle-status').change(function () {
    let is_approve = $(this).is(':checked') ? 1 : 0;
    let userId = $(this).data('id');
    // console.log('User Id:', userId);
    // console.log('Status:', status);
    $.ajax({
        url: "{{ route('customer.status.update') }}",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: userId,
            is_approve: is_approve
        },
        success: function (response) {
            console.log(response.message);
        }
    });
});
});
</script>

          
          

