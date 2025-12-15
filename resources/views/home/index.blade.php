<!DOCTYPE html>
<html lang="en">

<head>

    <!-- css -->
    @include('home.css')

</head>

<body data-bs-spy="scroll" data-bs-target="#header" tabindex="0">

	<!--header-wrap-->
    @include('home.header')

    <!--slider-->
	@include('home.slider')

    <!--image-holder-->
    @include('home.image-holder')

    <!--Featured Books-->
    @include('home.FeaturedBooks')

    <!--Best Selling Book-->
    @include('home.BestSellingBook')

    <!--Popular Books-->
    @include('home.PopularBooks')

    <!--Quote-->
    @include('home.Quote')
    
	<!--Books with offer-->
    @include('home.Bookswithoffer')

	<!--newsletter-->
    @include('home.newsletter')

	<!--Articles-->
    @include('home.Articles')

	<!--Download app-->
    @include('home.Downloadapp')

	<!--footer-bottom-content-->
    @include('home.footerbottomcontent')

	<script src="{{asset('js/jquery-1.11.0.min.js')}}"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm"
		crossorigin="anonymous"></script>
	<script src="{{asset('js/plugins.js')}}"></script>
	<script src="{{asset('js/script.js ')}}"></script>

</body>

</html>