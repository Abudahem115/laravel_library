<!DOCTYPE html>
<html lang="en">
<head>
  
    <!-- css-->
    @include('admin.css')

    <script src="{{asset('admincss/assets/js/pace.min.js')}}"></script>

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 20px;
        }
    
        .table-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            overflow-x: auto; /* Ensures responsiveness on smaller devices */
            background-color: #14000000; /* Dark background for better contrast with white text */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
    
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
    
        th, td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #ddd;
            color: #ffffff; /* White text for both headers and rows */
        }
    
        th {
            background-color: #00000094; /* Header background color */
            color: #ffffff; /* White text */
            font-weight:inherit;
        }
    
        td {
            background-color: #06010100; /* Slightly lighter background for table rows */
        }
    
        tr:hover td {
            background-color: #5555556f; /* Hover effect on rows with a darker background */
        }
    
        img {
            border-radius: 5px; /* Slight rounding for image corners */
        }
    
        @media (max-width: 768px) {
            th, td {
                padding: 10px;
            }
    
            img {
                height: 80px;
                width: 80px;
            }
        }
        .element {
            padding: 0 1em; /* or margin: 0 1em; */
            align-items: center;
            display: flex;
            justify-content: center;
        }
    </style>
    
    
 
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


        <div class="table-container">
            <table>
                <tr>
                    <th>Product Title</th>
                    <th>Author's name</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Image</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
                @foreach($product as $products)
                <tr>
                    <td>{{$products->title}}</td>
                    <td>{{$products->author}}</td>
                    <td>{{$products->description}}</td>
                    <td>{{$products->category}}</td>
                    <td>{{$products->price}}</td>
                    <td>{{$products->quantity}}</td>
                    <td>
                        <img height="120" width="200" src="products/{{$products->image}}">
                    </td>
                    <td>
                        <a class="btn btn-success" href="{{url('update_product',$products->id)}}">Edit</a>
                    </td>
                    <td>
                        <a class="btn btn-danger" onclick="confirmation(event)" href="{{url('delete_product',$products->id)}}">Delete</a>
                    </td>
                </tr>
                @endforeach
            </table>
            <div class="element">
                {{$product->onEachSide(3)->links()}}
            </div>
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
