@extends('layout/master')
@section('title','Contact')
@section('content')
<!--Page Title-->
<section class="page-banner">
    <div class="image-layer" style="background-image: url(<?php echo asset('images/background/banner-1.jpg'); ?>);"></div>
    <div class="banner-inner">
        <div class="auto-container">
            <div class="inner-container clearfix">
                <h1>Contact Us</h1>
                <div class="page-nav">
                    <ul class="bread-crumb clearfix">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="#">Yacht</a></li>
                        <li>Contact Us</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!--Contact Section-->
<section class="contact-section">
    <div class="auto-container">
        <div class="info-container">
            <div class="row clearfix">
                <!--Info Block-->
                <div class="info-block col-xl-4 col-lg-6 col-md-6 col-sm-12 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                    <div class="inner-box">
                        <div class="icon-box">
                            <span class="flaticon-address"></span>
                        </div>
                        <div class="title-box">
                            <h4>Address</h4>
                            <div class="subtitle">For Visit Our Office</div>
                        </div>
                        <div class="content-box">
                            <div class="text">26, NY 10005</div>
                        </div>
                    </div>
                </div>
                <!--Info Block-->
                <div class="info-block col-xl-4 col-lg-6 col-md-6 col-sm-12 wow fadeInLeft" data-wow-delay="300ms" data-wow-duration="1500ms">
                    <div class="inner-box">
                        <div class="icon-box">
                            <span class="flaticon-smartphone-3"></span>
                        </div>
                        <div class="title-box">
                            <h4>Phone</h4>
                            <div class="subtitle">For mobile fans</div>
                        </div>
                        <div class="content-box">
                            <div class="text">Call Us On: 123 456 789 & <br>123 456 789 </div>
                        </div>
                    </div>
                </div>
                <!--Info Block-->
                <div class="info-block col-xl-4 col-lg-6 col-md-6 col-sm-12 wow fadeInLeft" data-wow-delay="600ms" data-wow-duration="1500ms">
                    <div class="inner-box">
                        <div class="icon-box">
                            <span class="flaticon-email-1"></span>
                        </div>
                        <div class="title-box">
                            <h4>Email</h4>
                            <div class="subtitle">For Ask Anything</div>
                        </div>
                        <div class="content-box">
                            <div class="text">dummy@gmail.com </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="contact-container">
            <div class="row clearfix">
                <!--Form-->
                <div class="form-column col-lg-6 col-md-12 col-sm-12">
                    <div class="inner wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
                        <div class="row">
                            <div class="col-md-12">
                                @if(Session::has('msg'))
                                    <p class="alert alert-success">{{Session::get('msg')}}</p>
                                @endif
                            </div>
                        </div>
                        <div class="sec-title">
                            <h2>Send <strong>Your Message</strong></h2>
                            <div class="lower-text">Don’t Hesitate to Contact US</div>
                        </div>
                        <div class="default-form contact-form">
                            <form method="post" id="contact-form" action="{{route('storecontact')}}">
                                @csrf
                                <div class="row clearfix">          
                                    <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                        <div class="field-label">Name</div>
                                        <div class="field-inner">
                                            <input type="text" name="username" placeholder="Your Name" required="" value="">
                                        </div>
                                        @error('username')
                                            <span class="alert alert-danger">{{$message}}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                        <div class="field-label">Email</div>
                                        <div class="field-inner">
                                            <input type="email" name="email" placeholder="Email Address" required="" value="">
                                             @error('email')
                                                <span class="alert alert-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                        <div class="field-label">Subject</div>
                                        <div class="field-inner">
                                             <input type="text" name="subject" placeholder="Enter Subject" required="" value="">
                                              @error('text')
                                                <span class="alert alert-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                        <div class="field-label">Message</div>
                                        <div class="field-inner">
                                            <textarea name="message" placeholder="Write your message..." required=""></textarea>
                                            @error('message')
                                                <span class="alert alert-danger">{{$message}}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                        <button type="submit" class="theme-btn btn-style-three"><span class="btn-title">Send Your Message</span></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!--Map-->
                <div class="map-column col-lg-6 col-md-12 col-sm-12">
                    <div class="inner wow fadeInRight" data-wow-delay="300ms" data-wow-duration="1500ms">
                        <!--Map Box-->
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d26547244.271511067!2d-117.01636460436099!3d35.68610153701994!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x54eab584e432360b%3A0x1c3bb99243deb742!2sUnited%20States!5e0!3m2!1sen!2s!4v1692612258002!5m2!1sen!2s" width="600" height="680" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
</section>
@endsection('content')
