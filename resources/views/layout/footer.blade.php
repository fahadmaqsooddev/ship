<?php
    use App\Models\Logo;
    $logo=Logo::first();
?>
<!-- Main Footer -->
<footer class="main-footer footer-style-three">
    <div class="outer-container">

        <div class="upper-row">
            <div class="auto-container">
                <div class="inner clearfix">
                    <div class="logo-box">
                        <a href="#"><img src="{{asset('admin/uploads/'.$logo->image)}}" alt=""></a>
                    </div>
                    <!--Language-->
                    <div class="drop-link">
                        <div class="link-btn">
                            <span class="txt">English</span>
                            <span class="arrow fa fa-angle-down"></span>
                        </div>
                        <div class="link-dropdown">
                            <ul>
                                <li><a href="#">German</a></li>
                                <li><a href="#">Italian</a></li>
                                <li><a href="#">Chinese</a></li>
                                <li><a href="#">Russian</a></li>
                            </ul>
                        </div>
                    </div>
                    <!--Currency-->
                    <div class="drop-link currency">
                        <div class="link-btn">
                            <span class="txt">USD</span>
                            <span class="arrow fa fa-angle-down"></span>
                        </div>
                        <div class="link-dropdown">
                            <ul>
                                <li><a href="#">AED</a></li>
                                <li><a href="#">Robel</a></li>
                                <li><a href="#">Yuan</a></li>
                                <li><a href="#">USD</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="useful-links">
                        <div class="links-btn">
                            <span class="btn-txt">Useful Links</span>
                        </div>
                        <div class="links-panel">
                            <ul class="links">
                                 <li><a href="{{route('home')}}">About Us</a></li>
                                <li><a href="{{route('aboutus')}}">About Us</a></li>
                                <li><a href="{{route('blog')}}">Blog</a></li>
                                <li><a href="{{route('contact')}}">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lower-row">
            <div class="auto-container">
                <div class="inner clearfix">
                    <div class="social-links-two">
                        <ul class="clearfix">
                            <li><a href="#"><span class="fab fa-facebook-f"></span></a></li>
                            <li><a href="#"><span class="fab fa-twitter"></span></a></li>
                            <li><a href="#"><span class="fab fa-youtube"></span></a></li>
                            <li><a href="#"><span class="fas fa-rss"></span></a></li>
                        </ul>
                    </div>
                    <div class="copyright">Copyright &copy; 2023 Yacht. All Rights Reserved.</div>
                    <div class="payment-cards">
                        <ul class="clearfix">
                            <li><a href="#"><img src="images/icons/payment-card-1.png" alt=""></a></li>
                            <li><a href="#"><img src="images/icons/payment-card-2.png" alt=""></a></li>
                            <li><a href="#"><img src="images/icons/payment-card-3.png" alt=""></a></li>
                            <li><a href="#"><img src="images/icons/payment-card-4.png" alt=""></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</footer>

</div>
<!--End pagewrapper-->

<!--Scroll to top-->
<div class="scroll-to-top scroll-to-target" data-target="html"><span class="icon flaticon-back"></span></div>

<script src="js/jquery.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/jquery-ui.js"></script>
<script src="js/jquery.fancybox.js"></script>
<script src="js/owl.js"></script>
<script src="js/appear.js"></script>
<script src="js/wow.js"></script>
<script src="js/scrollbar.js"></script>
<script src="js/datetimepicker.js"></script>
<script src="js/validate.js"></script>
<script src="js/paroller.js"></script>
<script src="js/element-in-view.js"></script><script src="js/custom-script.js"></script>

</body>

</html>