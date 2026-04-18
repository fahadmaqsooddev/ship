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

<!--News Section-->
<section class="news-section-two">
    <div class="auto-container">
        <div class="title-row clearfix">
            <div class="sec-title">
                <h2>Get inspiration for <strong>your next trip</strong></h2>
            </div>
        </div>
        <div class="row clearfix">
            @if($blogs)
                @foreach($blogs as $blog)
                    <!--News Block-->
                    <div class="news-block-three col-lg-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image">
                                    <a href="{{route('blogdetail',['id'=>$blog->id])}}"><img src="{{asset('admin/uploads/'.$blog->image)}}" alt="" title=""></a>
                                </figure>
                            </div>
                            <div class="lower-content">
                                <div class="content">
                                    <div class="cat-info">
                                        
                                    </div>
                                    <h4><a href="{{route('blogdetail',['id'=>$blog->id])}}">{{$blog->heading}}</a></h4>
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
@endsection('content')