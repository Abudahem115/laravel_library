<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin.css')
    <script src="{{asset('admincss/assets/js/pace.min.js')}}"></script>
    <style>
      <style>
    .table_deg {
        text-align: center;
        margin: 50px auto; /* Centered and with top margin */
        border: 1px solid #e0e0e0; /* Softer, neutral border */
        width: 650px; /* Slightly increased width for balance */
        border-radius: 10px; /* Rounded corners for a modern look */
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); /* Soft shadow for depth */
        background-color: #f9f9f9; /* Light background color for table */
    }

    th {
        background-color: #6c63ff; /* Vivid header color */
        padding: 15px;
        font-size: 18px; /* Slightly smaller, consistent size */
        border: none; /* Removed borders for cleaner look */
        font-weight: bold;
        color: white;
        text-transform: uppercase; /* Modern uppercase style */
    }

    td {
        color: #333; /* Dark text for readability */
        padding: 12px; /* Adjusted padding for balance */
        border: 1px solid #e0e0e0; /* Lighter, clean borders */
        font-size: 16px;
        background-color: white; /* Alternating row colors */
        transition: background-color 0.3s ease; /* Smooth hover effect */
    }

    tr:nth-child(even) td {
        background-color: #f3f3f3; /* Light gray for alternating rows */
    }

    tr:hover td {
        background-color: #ecebff; /* Subtle hover effect on rows */
    }

    table {
        border-collapse: collapse; /* Remove spacing between borders */
        width: 100%; /* Ensure table takes up full container width */
    }
</style>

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
        
              <div>

                <h1 style="color: rgb(204, 204, 204)">Add Category</h1>
              
            <form action="{{url('add_category')}}" method="post" style="margin-top: 30px; padding: 8px;">

              @csrf

              <div style="display: flex; justify-content: center; align-items: center; gap: 15px; margin-top: 30px;">
                <input type="text" name="category" algin="center" 
                    style="width: 100%; height: 50px; padding: 10px 15px; font-size: 16px; border-radius: 8px; border: 1px solid #dcdcdc; box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05); transition: all 0.3s ease;">
            
                <input class="btn btn-primary" type="submit" value="Add Category" 
                    style="height: 50px; padding: 0 20px; background-color: #6c63ff; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer; transition: background-color 0.3s ease, transform 0.3s ease;">
            </div>
            

            </form>

          </div>


          <div>

            <table class="table_deg">

              <tr>
                <th>Category Name</th>

                <th>Delete</th>

                <th>Edit</th>
              </tr>

              @foreach ($data as $data)

              <tr>
                <td>{{$data->category_name}}</td>

                

                <td>
                  <a class="btn btn-danger" onclick="confirmation(event)" href="{{url('delete_category',$data->id)}}">Delete</a>
                </td>

                <td>
                  <a class="btn btn-success" href="{{url('edit_category',$data->id)}}">Edit</a>
                </td>
              </tr>

              @endforeach
              
            </table>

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