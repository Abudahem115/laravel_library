<!DOCTYPE html>
<html lang="en">
<head>
  
    <!-- css-->
    @include('admin.css')

    <script src="{{asset('admincss/assets/js/pace.min.js')}}"></script>
 
</head>

<body class="bg-theme bg-theme1">
 
<!-- Start wrapper-->
 <div id="wrapper">
 
   <!--header-->
   @include('admin.header')

   <style type="text/css">
    .div_deg
    {
        display: flex;
        justify-content:center;
        align-items: center;
        margin: 60px;
    }

   </style>
   <!--end-->

<div class="clearfix"></div>
	
  <div class="content-wrapper">
    <div class="container-fluid">

    <!--Start sidebar-wrapper-->
    @include('admin.sidebar')
    <!--End sidebar-wrapper-->

    <div>

        <h1 style="color: rgb(204, 204, 204); margin-bottom: 20px; ">Update Category</h1>

        <form action="{{url('update_category',$data->id)}}" method="POST" style="margin-top: 30px;">

            @csrf

            <div style="display: flex; justify-content: center; align-items: center; gap: 15px;">
                <input type="text" name="category" value="{{$data->category_name}}" 
                       style="width: 40%; height: 50px; padding: 6px; font-size: 14px; border-radius: 5px; border: 1px solid #ccc;">
                       
                <input class="btn btn-primary" type="submit" value="Update Category" style="height: 50px;">
            </div>
            

        </form>


    </div>
	  
	<!--start overlay-->
		  <div class="overlay toggle-menu"></div>
		<!--end overlay-->
		
    </div>
    <!-- End container-fluid-->
    
    </div><!--End content-wrapper-->
   <!--Start Back To Top Button-->
    <a href="javaScript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i> </a>
    <!--End Back To Top Button-->
	
	<!--Start footer-->
	@include('admin.footer')
	<!--End footer-->
	
    <!--start color switcher-->
   @include('admin.theme')
   <!--end color switcher-->
   
  </div><!--End wrapper-->

   <!--javascript-->
   @include('admin.js')

  
</body>
</html>
