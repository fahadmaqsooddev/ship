<?php
    use App\Models\Logo;
    $logo=Logo::first();
?>
<body>

<div class="page-wrapper">
    <!-- Preloader -->
 

    <!-- Main Header -->
    <header class="main-header header-style-three">
        <!-- Header Top -->
        <div class="header-top header-top-three">
            <div class="auto-container">
				<div class="inner clearfix">
                    <div class="top-left clearfix">
                        <div class="language">
                            <ul class="clearfix">
                                <li class="active"><a href="#">en</a></li>
                                <li><a href="#">rus</a></li>
                            </ul>
                        </div>
                        <div class="social-links">
                            <ul class="clearfix">
                                <li><a href="#"><span class="fab fa-facebook-f"></span></a></li>
                                <li><a href="#"><span class="fab fa-twitter"></span></a></li>
                                <li><a href="#"><span class="fab fa-youtube"></span></a></li>
                                <li><a href="#"><span class="fas fa-rss"></span></a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="contact-text">
                        <span class="icon flaticon-assistance"></span>
                        <span class="txt">Speak to Tour Planner : <a href="tel:555626-0234">555 626-0234</a>  [9am to 6pm]</span>
                    </div>
    
                    <!-- <div class="top-right clearfix">
                        <div class="my-account">
                            <ul class="clearfix">
                                <li><a href="#"><span class="icon flaticon-password"></span> Login</a></li>
                                <li><a href="#"><span class="icon flaticon-user-2"></span> Signup</a></li>
                            </ul>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>

        <!-- Header Upper -->
        <div class="header-upper">
            <div class="auto-container">
                <div class="inner clearfix">
                    <!--Logo-->
                    <div class="logo-box">
                        <div class="logo"><a href="index.php" ><img src="{{asset('admin/uploads/'.$logo->image)}}"  ></a></div>
                    </div>
                    <div class="nav-content clearfix">
                        <div class="nav-outer clearfix">
                            <!--Mobile Navigation Toggler-->
                            <div class="mobile-nav-toggler"><span class="icon flaticon-menu-1"></span></div>

                            <!-- Main Menu -->
                            <nav class="main-menu navbar-expand-md navbar-light">
                                <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                    <ul class="navigation clearfix">
                                        <li><a href="{{route('home')}}">Home</a></li>
										<li><a href="{{route('aboutus')}}">About Us</a></li>
                                        <li><a href="{{route('blog')}}">Blog</a></li>
										<li><a href="{{route('contact')}}">Contact</a></li>
                                    </ul>
                                </div>
                            </nav>
                        </div>

                        <!--Search Btn-->
                        <div class="search-btn">
                            <button type="button" class="theme-btn search-toggler"><span class="icon flaticon-magnifying-glass"></span></button>
                        </div>

                       

                        <!--Link Box-->
                        <!-- <div class="link-box">
                            <a href="#" class="theme-btn btn-style-one"><div class="btn-title">Book Now</div></a>
                        </div> -->

                    </div>
                </div>
            </div>
        </div>
        <!--End Header Upper-->

        <!-- Sticky Header  -->
        <div class="sticky-header">
            <div class="auto-container clearfix">
                <!--Logo-->
                <div class="logo pull-left">
                    <a href="index.php" title=""><img src="{{asset('admin/uploads/'.$logo->image)}}" alt="" title=""></a>
                </div>
                <!--Right Col-->
                <div class="pull-right clearfix">
                    <!-- Main Menu -->
                    <nav class="main-menu clearfix">
                        <!--Keep This Empty / Menu will come through Javascript-->
                    </nav><!-- Main Menu End-->

                    <!--Search Btn-->
                    <div class="search-btn">
                        <button type="button" class="theme-btn search-toggler"><span class="icon flaticon-magnifying-glass"></span></button>
                    </div>

                    <!--Book Btn-->
                    <!-- <div class="booking-link">
                        <a href="#" class="theme-btn btn-style-one"><div class="btn-title">Book Now</div></a>
                    </div> -->
                </div>
            </div>
        </div><!-- End Sticky Menu -->

        <!-- Mobile Menu  -->
        <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><span class="icon flaticon-targeting-cross"></span></div>
            
            <nav class="menu-box">
                <div class="nav-logo"><a href="index.php"><img src="{{asset('images/download_ship.png')}}" alt="" title=""></a></div>
                <div class="menu-outer"></div>
				<!--Social Links-->
				<div class="social-links">
					<ul class="clearfix">
						<li><a href="#"><span class="fab fa-twitter"></span></a></li>
						<li><a href="#"><span class="fab fa-facebook-square"></span></a></li>
						<li><a href="#"><span class="fab fa-pinterest-p"></span></a></li>
						<li><a href="#"><span class="fab fa-instagram"></span></a></li>
						<li><a href="#"><span class="fab fa-youtube"></span></a></li>
					</ul>
                </div>
            </nav>
        </div><!-- End Mobile Menu -->
    </header>
    <!-- End Main Header -->

    <!--Search Popup-->
    <div id="search-popup" class="search-popup">
        <div class="close-search theme-btn"><span class="flaticon-targeting-cross"></span></div>
        <div class="popup-inner">
            <div class="overlay-layer"></div>
            <div class="search-form">
                <form method="post" action="#">
                    <div class="form-group">
                        <fieldset>
                            <input type="search" class="form-control" name="search-input" value="" placeholder="Search Here" required >
                            <input type="submit" value="Search Now!" class="theme-btn">
                        </fieldset>
                    </div>
                </form>
           
               
            </div>
            
        </div>
    </div>

    