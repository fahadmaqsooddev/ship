@extends('layout/master')
@section('title','Blog')
@section('content')
<!--Page Title-->
<section class="page-banner">
    <div class="image-layer" style="background-image:url(<?php echo asset('images/background/banner-1.jpg')?>);"></div>
    <div class="banner-inner">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <h1>Blogs</h1>
                <div class="page-nav">
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="#">Yacht</a></li>
                        <li>Blogs</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="sidebar-page-container">
        <div class="auto-container">
            <div class="row clearfix">
                
                <!--Content Side-->
                <div class="content-side col-lg-12 col-md-12 col-sm-12">
                    <div class="blog-content">
                        <div class="news-post-details">

                            <!--News Block-->
                            <div class="news-block-six">
                                <div class="inner-box">
                                    <div class="image-box">
                                        <figure class="image">
                                            <img src="{{asset('admin/uploads/'.$find->image)}}" alt="{{$find->heading}}" title="">
                                        </figure>
                                       
                                    </div>
                                    <div class="content-box">
                                        <div class="inner">
                                            <div class="content">
                                                
                                                <h3>{{$find->heading}}</h3>
                                                <div class="text">
                                                    <p>{!!$find->description!!}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>     
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection