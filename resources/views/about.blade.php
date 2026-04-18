@extends('layout/master')
@section('title','About Us')
@section('content')
<section class="page-banner">
    <div class="image-layer" style="background-image:url(<?php echo asset('images/background/banner-1.jpg') ?>);"></div>

    <div class="banner-inner">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <h1>About Us</h1>
                <div class="page-nav">
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li>About Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Welcome Section -->
<section class="welcome-section">
    <div class="auto-container">
        <div class="title-box wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
            <h2>Our owner <strong>of the week</strong></h2>
            <div class="text">I discovered Click&Boat surfing the Internet. I am a naturally curious person, and your website caught my attention right away. I started reading about your general terms and conditions, where I quickly found a phone number. After talking to the client service, which was very pleasing, I decided to try out the platform.</div>
            <div class="text">At the age of 16, I was volunteering for the Red Cross of the Sea, where our goal was to assure sailing regattas. It is during that period that I learned to navigate on small boats for the first time. After 30 years, I finally got to own my first fishing boat bigger than 8 meters in length. Five years ago, a friend of mine who made his fishing boat available for charter, invited me to come aboard with him and some clients. It is then that I saw how much people appreciated the sea. So, I decided to pass my professional license to be able to take people out on the water in Mallorca.</div>
        </div>
        
        <div class="image-box wow fadeInUp" data-wow-delay="0ms" data-wow-duration="1500ms">
            <img src="{{asset('images/resource/featured-image-28.jpg')}}" alt="">
        </div>

    </div>
</section>
@endsection('content')