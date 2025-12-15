<div id="header-wrap" style="background-color: #f3f2ed; padding: 0.1px 20px; display: flex; justify-content: space-between; align-items: center;">
    
    <!-- Social Links Section -->
    <div class="social-links" style="display: flex; gap: 15px; ">
        <a href="#" style="color: #333;"><i class="icon icon-facebook"></i></a>
        <a href="#" style="color: #333;"><i class="icon icon-twitter"></i></a>
        <a href="#" style="color: #333;"><i class="icon icon-youtube-play"></i></a>
        <a href="#" style="color: #333;"><i class="icon icon-behance-square"></i></a>
    </div>
    
    <!-- Account and Actions Section -->
    <div class="right-element" style="display: flex; align-items: center; gap: 15px;">
        @if (Route::has('login'))
            @auth
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <a href="{{url('mycart')}}" style="text-decoration: none; color: #333; font-size: 14px;">
                        <i class="icon icon-clipboard" style="margin-right: 5px;"></i>
                        [{{$count}}]
                    </a>
                    <button class="icon-logout" type="submit" style="background: none; border: none; font-size: 14px; color: #333; cursor: pointer;">
                        LOGOUT
                    </button>
                </form>
            @else
                <a href="{{ url('/login') }}" style="text-decoration: none; color: #333; font-size: 14px;">
                    <i class="icon icon-user" style="margin-right: 5px;"></i> Account
                </a>
                <a href="#" style="text-decoration: none; color: #333; font-size: 14px;">
                    <i class="icon icon-clipboard" style="margin-right: 5px;"></i>
                </a>
            @endauth
        @endif

        <!-- Search Icon -->
        <div class="action-menu">
            <div class="search-bar">
                <a href="#" class="search-button search-toggle" data-selector="#header-wrap">
                    <i class="icon icon-search"></i>
                </a>
                <form role="search" method="get" class="search-box">
                    <input class="search-input" placeholder="Search" type="search">
                </form>
            </div>
        </div>
    </div>

</div>

<header id="header">
    <div class="container-fluid">
        <div class="row">

            <div class="col-md-2">
                <div class="main-logo">
                    <a href="/"><img src="/images/668.png" alt="logo"></a>
                </div>

            </div>

            <div class="col-md-10">

                <nav id="navbar">
                    <div class="main-menu stellarnav">
                        <ul class="menu-list">
                            <li class="menu-item active" ><a href="/">Home</a></li>
                            <li class="menu-item has-sub">
                                <a href="#pages" class="nav-link">Pages</a>

                                <ul>
                                    <li class="active"><a href="{{url('/')}}">Home</a></li>
                                    <li><a href="about.html">About </a></li>
                                    <li><a href="styles.html">Styles </a></li>
                                    <li><a href="blog.html">Blog </a></li>
                                    <li><a href="single-post.html">Post Single </a></li>
                                    <li><a href="shop.html">Our Store </a></li>
                                    <li><a href="single-product.html">Product Single </a></li>
                                    <li><a href="contact.html">Contact</a></li>
                                    <li><a href="thank-you.html">Thank You</a></li>
                                </ul>

                            </li>
                            <li class="menu-item"><a href="#featured-books" class="nav-link">Featured</a></li>
                            <li class="menu-item"><a href="#popular-books" class="nav-link">Popular</a></li>
                            <li class="menu-item"><a href="#special-offer" class="nav-link">Offer</a></li>
                            <li class="menu-item"><a href="#latest-blog" class="nav-link">Articles</a></li>
                            <li class="menu-item"><a href="#download-app" class="nav-link" >Download App</a></li>
                        </ul>

                        <div class="hamburger">
                            <span class="bar"></span>
                            <span class="bar"></span>
                            <span class="bar"></span>
                        </div>

                    </div>
                </nav>

            </div>

        </div>
    </div>
</header>