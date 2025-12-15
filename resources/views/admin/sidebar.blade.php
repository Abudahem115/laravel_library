

<!--Start sidebar-wrapper-->
<div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
    <div class="brand-logo">
     <a href="index.html">
      <h5 class="logo-text">Dashtreme Admin</h5>
    </a>
  </div>
  <ul class="sidebar-menu do-nicescrol">
     <li class="sidebar-header">MAIN NAVIGATION</li>
     <li>
      <a href="{{url('admin/dashboard')}}">
         <i class="zmdi zmdi-view-dashboard"></i> <span>Dashboard</span>
       </a>
     </li>

     <li>
       <a href="{{url('view_category')}}">
         <i class="zmdi zmdi-grid"></i> <span>Category</span>
       </a>
     </li>

     <li class="nav-item dropdown">
    <a href="#" class="nav-link dropdown-toggle" id="formsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="zmdi zmdi-format-list-bulleted"></i> <span>product</span> 
    </a>
    <div class="dropdown-menu" aria-labelledby="formsDropdown">
        <a class="dropdown-item" href="{{url('add_product')}}">Add Product</a>
        <a class="dropdown-item" href="{{url('view_product')}}">View Product</a>
    </div>
</li>

      
   </ul>
  
  </div>
  <!--End sidebar-wrapper-->