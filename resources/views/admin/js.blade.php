
 <!-- Bootstrap core JavaScript-->
 <script src="{{asset('admincss/assets/js/jquery.min.js')}}"></script>
 <script src="{{asset('admincss/assets/js/popper.min.js')}}"></script>
 <script src="{{asset('admincss/assets/js/bootstrap.min.js')}}"></script>
   
<!-- simplebar js -->
 <script src="{{asset('admincss/assets/plugins/simplebar/js/simplebar.js')}}"></script>
 <!-- sidebar-menu js -->
 <script src="{{asset('admincss/assets/js/sidebar-menu.js')}}"></script>
 <!-- loader scripts -->
 <script src="{{asset('admincss/assets/js/jquery.loading-indicator.js')}}"></script>
 <!-- Custom scripts -->
 <script src="{{asset('admincss/assets/js/app-script.js')}}"></script>
 <!-- Chart js -->
 
 <script src="{{asset('admincss/assets/plugins/Chart.js/Chart.min.js')}}"></script>

 <!-- Index js -->
 <script src="{{asset('admincss/assets/js/index.js')}}"></script>

 <script type="text/javascript">
    function confirmation(ev) {
        ev.preventDefault(); // Prevent the default action (e.g., page redirect)

        var urlToRedirect = ev.currentTarget.getAttribute('href'); // Get the URL from the element's href attribute

        console.log(urlToRedirect); // For debugging purposes

        swal({
            title: "Are you sure you want to delete this?",
            text: "This action will be permanent and cannot be undone.",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        })
        .then((willCancel) => { // Wait for the user's response
            if (willCancel) {
                window.location.href = urlToRedirect; // Redirect if the user confirms
            }
        });
    }
</script>

<!-- Include SweetAlert script -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

 
