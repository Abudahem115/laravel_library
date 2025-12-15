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
   <!--end-->

<div class="clearfix"></div>
	
  <div class="content-wrapper">
    <div class="container-fluid">

    <!--Start sidebar-wrapper-->
    @include('admin.sidebar')
    <!--End sidebar-wrapper-->

        <!--start Dashboard Content-->
        @include('admin.Dashboard')
        <!--End Dashboard Content-->
	  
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
