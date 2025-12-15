<!DOCTYPE html>
<html lang="en">
<head>
  
    <!-- css-->
    @include('admin.css')

    <script src="{{asset('admincss/assets/js/pace.min.js')}}"></script>
    <style>
    <style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f0f4f8;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: flex-start; /* Aligned to the top for better scroll behavior */
        min-height: 100vh;
        padding-top: 50px; /* To add some space from the top */
    }

    .form-container {
        background-color: #ffffff;
        padding: 40px; /* Generous padding */
        border-radius: 15px;
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        width: 95%; /* Full-width design with a margin */
        max-width: 100%; /* Ensure full width */
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        margin: 0; /* Removes margin to allow full-width use */
    }

    .form-container:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    

    label {
        display: block;
        font-weight: 600;
        margin-bottom: 10px;
        color: #444;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    textarea,
    select {
        width: 100%; /* Full width */
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid #ddd;
        border-radius: 12px;
        box-sizing: border-box;
        font-size: 16px; /* Slightly larger for readability on large screens */
        color: #333;
        transition: border-color 0.3s ease, background-color 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    textarea:focus,
    select:focus {
        border-color: #6c63ff;
        background-color: #eef2ff;
        outline: none;
    }

    textarea {
        resize: vertical;
        min-height: 140px;
    }

    input[type="file"] {
        padding: 12px;
    }

    .btn-success {
        width: 100%; /* Full-width button */
        padding: 16px;
        background-color: #6c63ff;
        border: none;
        border-radius: 12px;
        color: white;
        font-size: 17px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .btn-success:hover {
        background-color: #514ab6;
        transform: translateY(-3px);
    }

    .btn-success:active {
        transform: translateY(1px);
    }

    #file-name {
        font-style: italic;
        font-size: 13px;
        color: #777;
        margin-bottom: 12px;
    }

    @media (max-width: 768px) {
        .form-container {
            padding: 25px;
            width: 100%; /* Full width on mobile */
            max-width: 100%; /* Ensures scaling for smaller devices */
        }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        textarea,
        select {
            font-size: 14px;
        }

        .btn-success {
            font-size: 15px;
        }
    }
    @media (max-width: 768px) {
        h1 {
            font-size: 36px; /* Smaller heading on mobile */
        }
    }
    /* SearachBar */
.search-bar{
	margin-left: 20px;
	position: relative;
}

.search-bar input{
	 border: 0px solid #f1f1f1;
     font-size: 15px;
     width: 530px;
     border-radius: 0.25rem;
     height: 34px;
     padding: .375rem 2.0rem .375rem .75rem;
     background-color: rgba(255, 255, 255, 0.2);
}


.search-bar input::placeholder {
    color: #fff !important;
    font-size: 13px;
    opacity: .5 !important; /* Firefox */
}


.search-bar input:focus{ 
   background-color: rgba(0,0,0,.2);
   border: 0px solid #f1f1f1;
   box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.45)
}

.search-bar a i{
	position: absolute;
    top: 8px;
    right: 15px;
    color: #fff;
	 font-size: 16px;
}
</style>



 
</head>

<body class="bg-theme bg-theme1">
 
<!-- Start wrapper-->
 <div id="wrapper" >
 
   <!--header-->
   @include('admin.header')
   <!--end-->

<div class="clearfix" ></div>
	
  <div class="content-wrapper" >
    <div class="container-fluid" >

    <!--Start sidebar-wrapper-->
    @include('admin.sidebar')
    <!--End sidebar-wrapper-->

    <h1 style="color: rgb(204, 204, 204)">Add Category</h1>
    
    <div class="form-container">
        
  
      <form action="{{url('upload_product')}}" method="POST" enctype="multipart/form-data">
          @csrf <!-- CSRF token for security -->
          
          <label for="title">Product Title</label>
          <input type="text" name="title" required>

          <label for="title">Author's Name</label>
          <input type="text" name="author" required>
  
          <label for="description">Description</label>
          <textarea name="description" required></textarea>
  
          <label for="price">Price</label>
          <input type="number" name="price" required>
  
          <label for="quantity">Quantity</label>
          <input type="number" name="quantity" required>
  
          <label for="category">Product Category</label>
          <select name="category" required>
              <option>Select a Category</option>
              @foreach($category as $category)
              <option value="{{$category->category_name}}">{{$category->category_name}}</option>
              @endforeach
          </select>
  
          <label for="image">Product Image</label>
          <input type="file" name="image" required>
          <span id="file-name"></span>
  
          <input class="btn btn-success" type="submit" value="Add Product">
      </form>
  </div>
        
          
          <script>
            const fileInput = document.getElementById('image');
            const fileNameSpan = document.getElementById('file-name');
          
            fileInput.addEventListener('change', () => {
              if (fileInput.files.length > 0) {
                fileNameSpan.textContent = fileInput.files[0].name;
              } else {
                fileNameSpan.textContent = 'ไม่ได้เลือกไฟล์ใด';
              }
            });
          </script>
	  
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
