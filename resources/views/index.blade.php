@extends('layout/master')
@section('title','Boat')
@section('content')
<!-- Banner Section -->
<section class="banner-section banner-three">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12" style="padding: 0px !important;">
                
                   <video width="100%" height="100%" controls autoplay muted loop>
                      <source src="{{asset('admin/uploads/'.$about->image)}}" type="video/mp4" title="{{$about->heading}}">
                     </video> 
            </div>
        </div>
    </div>
</section>
<!--End Banner Section -->

<!--Destinations Section-->
<div class="auto-container">
        <div class="title-row clearfix mt-5">
            <div class="sec-title-two centered with-border">
                <h2>Our favourite  <strong>destinations</strong></h2>
                <div class="separator"></div>
            </div>
        </div>
        <div class="destinations-box">
            <div class="row clearfix">
                <!--Destination Block-->
                @if($boats)
                    @foreach($boats as $boat)
                        <div class="destination-block col-xl-3 col-lg-4 col-md-6 col-sm-12 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image">
                                    <a href="#"><img src="{{asset('admin/uploads/'.$boat->image)}}" alt="{{$boat->heading}}" title="" height="250px"></a>
                                </figure>
                                <div class="caption-box">
                                    <div class="title">Yachts for Rental</div>
                                </div>
                                <div class="hover-box">
                                    <div class="hover-inner">
                                        <div class="hover-content">
                                            <div class="icon-box"><span class="flaticon-england"></span></div>
                                            <h5 class="title">{{$boat->heading}}</h5>
                                            <div class="link-box">
                                                <a href="#" class="theme-btn btn-style-two"><div class="btn-title">View Detail</div></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="title-box">
                                <h4><a href="#">{{$boat->heading}}</a></h4>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
<!--Testimonials Section-->
<section class="testimonials-section-three">
    <div class="image-layer left-layer" style="background-image: url(<?php echo asset('images/background/image-10.png') ?>);"></div>

    <div class="auto-container">
        <div class="sec-title centered">
            <h2>Fellow sailors share  <strong>their amazing experiences</strong></h2>
        </div>
    </div>
    <div class="auto-container">

        <div class="carousel-box">
            <div class="testimonial-carousel-three owl-theme owl-carousel">
                <!--Testimonial Block-->
                @if($testimonials)
                    @foreach ($testimonials as $test)
                         <div class="testimonial-block-two">
                            <div class="inner-box">
                                <div class="content">
                                    <div class="info">
                                        <div class="row">
                                            <div class="col-md-5 col-5">
                                                 
                                            </div>
                                            <div class="col-md-2 col-2">
                                                <center></center><img src="{{asset('admin/uploads/'.$test->image)}}" class="img-fluid" style="border-radius:50%;width:50%"></center>
                                            </div>
                                            <div class="col-md-5 col-5">
                                            </div>
                                        </div>
                                        <div class="name mt-2">{{$test->heading}}</div>
                                        <div class="name mt-2">{!!$test->description!!}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                 @endforeach
            @endif
            </div>
        </div>
    </div>
</section>
<!--Welcome Section-->
<section class="welcome-section destinations-two">
    <div class="map-layer" style="background-image: url(<?php echo asset('images/background/map-image.png') ?>);"></div>
    <div class="auto-container">
        <div class="title-box wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
            <h2>{{$about->heading}}</strong></h2>
            <div class="text">{{$about->description}}</div>
        </div>

    </div>
</section>
<!--News Section-->
<section class="news-section-two">
    <div class="auto-container">
        <div class="title-row clearfix">
            <div class="sec-title">
                <h2>Get inspiration for <strong>your next trip</strong></h2>
            </div>
        </div>
        <div class="row clearfix">
            <!--News Block-->
            @if($blogs)
                @foreach($blogs as $blog)
                    <div class="news-block-three col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image">
                                    <a href="#"><img src="{{asset('admin/uploads/'.$blog->image)}}" alt="" title=""></a>
                                </figure>
                                <a href="#" class="link-layer"></a>
                            </div>
                            <div class="lower-content">
                                <div class="content">
                                    <h4><a href="#">{{$blog->heading}}</a></h4>
                                </div>
                                <div class="link-box">
                                    <a href="{{route('blogdetail',['id'=>$blog->id])}}">
                                        <span class="icon flaticon-logout"></span>
                                        <span class="link-text">Continue Reading</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>
@endsection