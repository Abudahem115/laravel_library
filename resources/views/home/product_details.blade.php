<!DOCTYPE html>
<html lang="en">

<head>

    <!-- css -->
    @include('home.css')

</head>

<body data-bs-spy="scroll" data-bs-target="#header" tabindex="0">

	<!--header-wrap-->
    @include('home.header')

    <section class="py-5">
        <div class="container px-4 px-lg-5 my-5">
            <div class="row gx-4 gx-lg-5 align-items-center">
                <div class="col-md-6"><img class="card-img-top mb-5 mb-md-0" src="/products/{{$data->image}}" alt="..." /></div>
                <div class="col-md-6">
                    <h1 class="display-5 fw-bolder">{{$data->title}}</h1>
                    <div class="fs-5 mb-5">
                        <span>{{$data->category}}</span></br>
                        <span class="text-decoration-line-through">฿60.00</span>
                        <span>฿{{$data->price}}</span>
                    </div>
                    <p class="lead">{{$data->description}}</p>
                        <a href="cart.html" class="d-flex">
                            <button class="btn btn-outline-dark flex-shrink-0" type="button">
                                <i class="bi-cart-fill me-1"> </i>
                                Add to cart
                            </button>
                        </a>
                </div>
            </div>
        </div>
    </section>
    <!-- Related items section-->
    <section class="py-5">
        <div class="container px-4 px-lg-5 mt-5">
            <h2 class="fw-bolder mb-4">Related Products</h2>
            <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                @foreach ($product as $products)
                    <div class="col mb-5">
                        <div class="card h-100">
                            <!-- Product image -->
                            <img class="card-img-top" src="/products/{{$products->image}}" alt="{{$products->title}}" />
                            
                            <!-- Product details -->
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <!-- Product name -->
                                    <h5 class="fw-bolder">{{ $products->title }}</h5>
                                    
                                    <!-- Product author (if exists) -->
                                    @if (!empty($products->author))
                                        <p>{{ $products->author }}</p>
                                    @endif
                                    
                                    <!-- Product price -->
                                    <p>{{ $products->price }}</p>
                                </div>
                            </div>
                            
                            <!-- Product actions -->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center">
                                    <a class="btn btn-outline-dark mt-auto" href="{{ url('product_details', $products->id) }}">READ MORE</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    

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