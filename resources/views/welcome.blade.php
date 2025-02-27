
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="TemplateMo">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">

    <title>{{env('APP_NAME')}}  | One Of The Best Leading Data Selling Platform.</title>

    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css">

    <link rel="stylesheet" href="assets/css/templatemo-lava.css">

    <link rel="stylesheet" href="assets/css/owl-carousel.css">

</head>

<body>




    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="/" class="logo">
                            {{env('APP_NAME')}}
                        </a>


                        <ul class="nav">
                            <li class="scroll-to-section"><a href="#welcome" class="menu-item">Home</a></li>
                            <li class="scroll-to-section"><a href="#about" class="menu-item">Services</a></li>
                            </li>
                            <li class="submenu">
                                <a href="javascript:;">Pricing Plans.</a>
                                <ul>
                                    <li><a href="#testimonials" class="menu-item">Data Pricing Plans..</a></li>
                                    <li><a href="#test" class="menu-item">Special Data Pricing Plans..</a></li>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:;">Discover More.</a>
                                <ul>
                                    <li><a href="{{ env('APP_URL') . '/auth/login' }}" class="menu-item">Login.</a></li>
                                    <li><a href="{{ env('APP_URL') . '/auth/register' }}" class="menu-item">Register.</a></li>
                                    <li><a href="{{ env('APP_URL') . '/forgot-password' }}" class="menu-item">Forgot Password.</a></li>

                                </ul>
                            </li>
                            <li class="scroll-to-section"><a href="#contact-us" class="menu-item">Contact Us</a></li>
                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <br><br><br><br>
    <!-- ***** Header Area End ***** -->


    <!-- ***** Welcome Area Start ***** -->
    <div class="welcome-area" id="welcome">
    <div class="container">
        <div class="row align-items-center">
            <div class="left-text col-lg-6 col-md-12 col-sm-12 col-xs-12"
                data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
                <h1>Your Ultimate <em>Telecoms</em> Wallet.</h1>
                <p>Welcome to your all-in-one Telecom Wallet, designed to streamline your telecommunications management.
                    Our platform allows you to easily manage your telecom services, track usage, and make payments, all in one place.
                    Enjoy seamless integration and enhanced convenience, tailored to meet your needs.</p>
                    <br><br><br>
                <a href="{{ env('APP_URL') . '/auth/login' }}" class="main-button-slider">Login</a>
                <br><br><br>
                <a href="{{ env('APP_URL') . '/auth/register' }}" class="main-button-slider">Register</a>
                <br><br><br><br><br><br>
            </div>

            <div class="right-image col-lg-6 col-md-12 col-sm-12 col-xs-12">
                <img src="img/smart.png" alt="Telecom Wallet" class="img-fluid mx-auto d-block" style="max-width: 100%; height: auto; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border: 1rem solid #fff;">
            </div>
        </div>
    </div>
</div>


    <!-- ***** Welcome Area End ***** -->
    <br> <br> <br> <br><br>
    <!-- ***** Features Big Item Start ***** -->
    <section class="section" id="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12"
                    data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
                    <div class="features-item">
                        <div class="features-icon">
                            <h2>01</h2>
                            <img src="assets/images/features-icon-1.png" alt="">
                            <h4>Buy Data</h4>
                            <p>Get Cheap Data Plans On All Networks on {{env('APP_NAME')}}.</p>
                            <a href="{{ env('APP_URL') . '/buy/data' }}" class="main-button">
                                Check Out More!
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12"
                    data-scroll-reveal="enter bottom move 30px over 0.6s after 0.4s">
                    <div class="features-item">
                        <div class="features-icon">
                            <h2>02</h2>
                            <img src="assets/images/features-icon-2.png" alt="">
                            <h4>Buy Airtime</h4>
                            <p>Buy Airtime At Cheaper And Recieve Discount When You Purchase Airtime On {{env('APP_NAME')}}.</p>
                            <a href="{{ env('APP_URL') . '/buy/data' }}" class="main-button">
                                Purchase Airtime
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12"
                    data-scroll-reveal="enter right move 30px over 0.6s after 0.4s">
                    <div class="features-item">
                        <div class="features-icon">
                            <h2>03</h2>
                            <img src="assets/images/features-icon-3.png" alt="">
                            <h4>Special Data Plans</h4>
                            <p>At {{env('APP_NAME')}}, Get Access To Extremely Cheap And Special Affordable Data Plans Which Is Only Availiable At {{env('APP_NAME')}}.</p>
                            <a href="#testimonials" class="main-button">
                                Purchase Special Data Plans.
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Features Big Item End ***** -->

    <div class="left-image-decor"></div>

    <!-- ***** Features Big Item Start ***** -->
    <section class="section" id="promotion">
        <div class="container">
            <div class="row">
                <div class="left-image col-lg-5 col-md-12 col-sm-12 mobile-bottom-fix-big"
                    data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
                    <img src="/img/send.png" style="border: 1rem solid #fff;" class="rounded img-fluid d-block mx-auto" alt="App">

                </div>
                <div class="right-text offset-lg-1 col-lg-6 col-md-12 col-sm-12 mobile-bottom-fix">
                    <ul>
                        <li data-scroll-reveal="enter right move 30px over 0.6s after 0.4s">
                            <img src="assets/images/about-icon-01.png" alt="">
                            <div class="text">
                                <h4>Send {{env('COIN_NAME')}} To Friends.</h4>
                                <p>Make Payment Easier For Friends To Pay With {{env('COIN_NAME')}} </p>
                            </div>
                        </li>
                        <li data-scroll-reveal="enter right move 30px over 0.6s after 0.5s">
                            <img src="assets/images/about-icon-02.png" alt="">
                            <div class="text">
                                <h4>Share Love, Share {{env('COIN_NAME')}}</h4>
                                 <p>Share {{env('COIN_NAME')}} with loved ones to show you care and create meaningful connections.</p>
                            </div>
                        </li>


                    </ul>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Features Big Item End ***** -->

    <section class="section" id="testimonials">
        <div class="container">
            <div class="row">
              <div class="col-lg-8 offset-lg-2">
                    <div class="center-heading">
                        <h2>Data  <em>Pricing</em> Plans.</h2>
                        <p>Check Out OUr Data Selling Plans. :</p>
                    </div>
                </div>
                <!-- Single Package -->
                <div class="col-lg-3 col-md-4">
                    <div class="pricing_wrap">
                        <div class="prt_head">
                            <img src="img/mtn.png" height="50" style="border-radius: 50%">
                        </div>
                        <div class="" style="text-align: center;">
                            <table class="table table-all ">
                                <table class="table table-all ">
                                    @foreach ($mtn as $mtns)
                                        <tr>
                                            <td style="color: rgb(5, 37, 78); font-size:16px; font-weight: bolder;">
                                                {{ $mtns->plan_name }} {{ $mtns->plan_size }} </td>
                                            <td style="color: rgb(5, 37, 78); font-size:16px;  font-weight: bolder;">
                                                <i> &#8358;{{ $mtns->pro }}</i>
                                            </td>
                                            <td style="color: rgb(5, 37, 78); font-size:12px;  font-weight: bolder;">
                                                <i>{{ $mtns->plan_day }}</i>
                                            </td>
                                        </tr>
                                    @endforeach

                                </table>
                            </table>
                        </div>
                        <div class="prt_footer">
                            <a href="{{ env('APP_URL') . '/auth/login' }}" class="btn choose_package"
                                style="background-color: orange;color: white;">Shop Now</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4">
                    <div class="pricing_wrap">
                        <div class="prt_head">

                            <img src="img/glo.png" height="50" style="border-radius: 50%">
                        </div>
                        <div class="" style="text-align: center;">
                            <table class="table table-all ">
                                <table class="table table-all ">
                                    @foreach ($glo as $mtns)
                                        <tr>
                                            <td style="color: rgb(5, 37, 78); font-size:16px; font-weight: bolder;">
                                            {{ $mtns->plan_name }} {{ $mtns->plan_size }} </td>
                                            <td style="color: rgb(5, 37, 78); font-size:16px;  font-weight: bolder;">
                                                <i> &#8358;{{ $mtns->pro }}</i>
                                            </td>
                                            <td style="color: rgb(5, 37, 78); font-size:12px;  font-weight: bolder;">
                                                <i>{{ $mtns->plan_day }}</i>
                                            </td>
                                        </tr>
                                    @endforeach

                                </table>
                            </table>
                        </div>
                        <div class="prt_footer">
                            <a href="{{ env('APP_URL') . '/auth/login' }}" class="btn choose_package"
                                style="background-color: orange;color: white;">Shop Now</a>
                        </div>
                    </div>
                </div>


                <div class="col-lg-3 col-md-4">
                    <div class="pricing_wrap">
                        <div class="prt_head">

                            <img src="img/airtel.png" height="50" style="border-radius: 50%">
                        </div>

                        <div class="" style="text-align: center;">
                            <table class="table table-all ">
                                <table class="table table-all ">
                                    @foreach ($airtel as $mtns)
                                        <tr>
                                            <td style="color: rgb(5, 37, 78); font-size:16px; font-weight: bolder;">
                                            {{ $mtns->plan_name }} {{ $mtns->plan_size }} </td>
                                            <td style="color: rgb(5, 37, 78); font-size:16px;  font-weight: bolder;">
                                                <i> &#8358;{{ $mtns->pro }}</i>
                                            </td>
                                            <td style="color: rgb(5, 37, 78); font-size:12px;  font-weight: bolder;">
                                                <i>{{ $mtns->plan_day }}</i>
                                            </td>
                                        </tr>
                                    @endforeach

                                </table>
                            </table>
                        </div>
                        <div class="prt_footer">
                            <a href="{{ env('APP_URL') . '/auth/login' }}" class="btn choose_package"
                                style="background-color: orange;color: white;">Shop Now</a>
                        </div>
                    </div>
                </div>



                <div class="col-lg-3 col-md-4">
                    <div class="pricing_wrap">
                        <div class="prt_head">

                            <img src="img/9mobile.png" height="50" style="border-radius: 50%">
                        </div>
                        <div class="" style="text-align: center;">
                            <table class="table table-all ">
                                <table class="table table-all ">
                                    @foreach ($mobile as $mtns)
                                        <tr>
                                            <td style="color: rgb(5, 37, 78); font-size:16px; font-weight: bolder;">
                                            {{ $mtns->plan_name }} {{ $mtns->plan_size }} </td>
                                            <td style="color: rgb(5, 37, 78); font-size:16px;  font-weight: bolder;">
                                                <i> &#8358;{{ $mtns->pro }}</i>
                                            </td>
                                            <td style="color: rgb(5, 37, 78); font-size:12px;  font-weight: bolder;">
                                                <i>{{ $mtns->plan_day }}</i>
                                            </td>
                                        </tr>
                                    @endforeach

                                </table>
                            </table>
                        </div>
                        <div class="prt_footer">
                            <a href="{{ env('APP_URL') . '/auth/login' }}" class="btn choose_package"
                                style="background-color: orange;color: white;">Shop Now</a>
                        </div>
                    </div>
                </div>

                <!-- Single Package -->
            </div>
            <br><br><br><br>

        </div>
    </section>
    <section class="section" id="test">
        <div class="container">
        <div class="row">
              <div class="col-lg-8 offset-lg-2">
                    <div class="center-heading">
                        <h2> Our <em>Special Data </em> Plans.</h2>
                        <p>Check Out Our Special Data Selling Plans. :</p>
                    </div>
                </div>
                <!-- Single Package -->
                <div class="col-lg-3 col-md-4">
                    <div class="pricing_wrap">
                        <div class="prt_head">
                            <img src="img/mtn.png" height="50" style="border-radius: 50%">
                        </div>
                        <div class="" style="text-align: center;">
                            <table class="table table-all ">
                                <table class="table table-all ">
                                    @foreach ($mtn1 as $mtns)
                                        <tr>
                                            <td style="color: rgb(5, 37, 78); font-size:16px; font-weight: bolder;">
                                                {{ $mtns->plan_name }} {{ $mtns->plan_size }} </td>
                                            <td style="color: rgb(5, 37, 78); font-size:16px;  font-weight: bolder;">
                                            <i> &#8358;{{ $mtns->amount }}</i>
                                            </td>
                                            <td style="color: rgb(5, 37, 78); font-size:12px;  font-weight: bolder;">
                                                <i>{{ $mtns->plan_day }}</i>
                                            </td>
                                        </tr>
                                    @endforeach

                                </table>
                            </table>
                        </div>
                        <div class="prt_footer">
                            <a href="{{ env('APP_URL') . '/buy/special/data/plans' }}" class="btn choose_package"
                                style="background-color: orange;color: white;">Shop Now</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4">
                    <div class="pricing_wrap">
                        <div class="prt_head">

                            <img src="img/glo.png" height="50" style="border-radius: 50%">
                        </div>
                        <div class="" style="text-align: center;">
                            <table class="table table-all ">
                                <table class="table table-all ">
                                    @foreach ($glo1 as $mtns)
                                        <tr>
                                            <td style="color: rgb(5, 37, 78); font-size:16px; font-weight: bolder;">
                                            {{ $mtns->plan_name }} {{ $mtns->plan_size }} </td>
                                            <td style="color: rgb(5, 37, 78); font-size:16px;  font-weight: bolder;">
                                            <i> &#8358;{{ $mtns->amount }}</i>
                                            </td>
                                            <td style="color: rgb(5, 37, 78); font-size:12px;  font-weight: bolder;">
                                                <i>{{ $mtns->plan_day }}</i>
                                            </td>
                                        </tr>
                                    @endforeach

                                </table>
                            </table>
                        </div>
                        <div class="prt_footer">
                            <a href="{{ env('APP_URL') . '/buy/special/data/plans' }}" class="btn choose_package"
                                style="background-color: orange;color: white;">Shop Now</a>
                        </div>
                    </div>
                </div>


                <div class="col-lg-3 col-md-4">
                    <div class="pricing_wrap">
                        <div class="prt_head">

                            <img src="img/airtel.png" height="50" style="border-radius: 50%">
                        </div>

                        <div class="" style="text-align: center;">
                            <table class="table table-all ">
                                <table class="table table-all ">
                                    @foreach ($airtel1 as $mtns)
                                        <tr>
                                            <td style="color: rgb(5, 37, 78); font-size:16px; font-weight: bolder;">
                                            {{ $mtns->plan_name }} {{ $mtns->plan_size }} </td>
                                            <td style="color: rgb(5, 37, 78); font-size:16px;  font-weight: bolder;">
                                            <i> &#8358;{{ $mtns->amount }}</i>
                                            </td>
                                            <td style="color: rgb(5, 37, 78); font-size:12px;  font-weight: bolder;">
                                                <i>{{ $mtns->plan_day }}</i>
                                            </td>
                                        </tr>
                                    @endforeach

                                </table>
                            </table>
                        </div>
                        <div class="prt_footer">
                            <a href="{{ env('APP_URL') . '/buy/special/data/plans' }}" class="btn choose_package"
                                style="background-color: orange;color: white;">Shop Now</a>
                        </div>
                    </div>
                </div>



                <div class="col-lg-3 col-md-4">
                    <div class="pricing_wrap">
                        <div class="prt_head">

                            <img src="img/9mobile.png" height="50" style="border-radius: 50%">
                        </div>
                        <div class="" style="text-align: center;">
                            <table class="table table-all ">
                                <table class="table table-all ">
                                    @foreach ($mobile1 as $mtns)
                                        <tr>
                                            <td style="color: rgb(5, 37, 78); font-size:16px; font-weight: bolder;">
                                            {{ $mtns->plan_name }} {{ $mtns->plan_size }} </td>
                                            <td style="color: rgb(5, 37, 78); font-size:16px;  font-weight: bolder;">
                                                <i> &#8358;{{ $mtns->amount }}</i>
                                            </td>
                                            <td style="color: rgb(5, 37, 78); font-size:12px;  font-weight: bolder;">
                                                <i>{{ $mtns->plan_day }}</i>
                                            </td>
                                        </tr>
                                    @endforeach

                                </table>
                            </table>
                        </div>
                        <div class="prt_footer">
                            <a href="{{ env('APP_URL') . '/buy/special/data/plans' }}" class="btn choose_package"
                                style="background-color: orange;color: white;">Shop Now</a>
                        </div>
                    </div>
                </div>

                <!-- Single Package -->
            </div>
        </div>
    </section>

    <div class="right-image-decor"></div>

    <!-- ***** Testimonials Starts ***** -->
    <section class="section" id="testimonials">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2">
                    <div class="center-heading">
                        <h2>What They Think <em>About Us</em></h2>
                        <p>Here's what our valued clients have to say about their experience with us:</p>
                    </div>
                </div>
                <div class="col-lg-10 col-md-12 col-sm-12 mobile-bottom-fix-big"
                    data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
                    <div class="owl-carousel owl-theme">
                    <div class="item service-item">
                            <div class="author">
                                <i><img src="assets/images/testimonial-author-1.png" alt="Author One"></i>
                            </div>
                            <div class="testimonial-content">
                                <ul class="stars">
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                </ul>
                                <h4>Abdulahi Musa</h4>
                                    <p>"{{env('APP_NAME')}}" has truly helped us. They've guided us through ups and downs with unwavering support.</p>



                            </div>
                        </div>
                        <div class="item service-item">
                            <div class="author">
                                <i><img src="assets/images/testimonial-author-1.png" alt="Author One"></i>
                            </div>
                            <div class="testimonial-content">
                                <ul class="stars">
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                </ul>
                                <h4>Olufemi Adegoke</h4>
                                <p>"{{env('APP_NAME')}}" has brought them back on track in our journey. The challenges they faced have turned into their successes."</p>


                            </div>
                        </div>



                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Testimonials Ends ***** -->


    <!-- ***** Footer Start ***** -->
    <footer id="contact-us">
        <div class="container">
            <div class="footer-content">
                <div class="row">
                    <!-- ***** Contact Form Start ***** -->
                    <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="contact-form">
                            <form id="contact" action="" method="post">
                                <div class="row">
                                    <div class="col-md-6 col-sm-12">
                                        <fieldset>
                                            <input name="name" type="text" id="name" placeholder="Full Name" required=""
                                                style="background-color: rgba(250,250,250,0.3);">
                                        </fieldset>
                                    </div>
                                    <div class="col-md-6 col-sm-12">
                                        <fieldset>
                                            <input name="email" type="text" id="email" placeholder="E-Mail Address"
                                                required="" style="background-color: rgba(250,250,250,0.3);">
                                        </fieldset>
                                    </div>
                                    <div class="col-lg-12">
                                        <fieldset>
                                            <textarea name="message" rows="6" id="message" placeholder="Your Message"
                                                required="" style="background-color: rgba(250,250,250,0.3);"></textarea>
                                        </fieldset>
                                    </div>
                                    <div class="col-lg-12">
                                        <fieldset>
                                            <button type="submit" id="form-submit" class="main-button">Send Message
                                                Now</button>
                                        </fieldset>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- ***** Contact Form End ***** -->
                    <div class="right-content col-lg-6 col-md-12 col-sm-12">
                    <h2>Reach Out To <em>Us</em></h2>
<p>We are here to assist you with any questions or concerns you may have. Whether you need support, have inquiries about our services, or just want to provide feedback, feel free to contact us. Our team is dedicated to providing you with the best possible service.
<br><br>For direct assistance, please use the contact form below or reach us at our provided email address. We look forward to hearing from you!</p>

                        <ul class="social">
                            <li><a href="{{$general->facebook}}"><i class="fa fa-facebook"></i></a></li>

                            <li><a href="{{$general->instagram}}"><i class="fa fa-instagram"></i></a></li>

                        </ul>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="sub-footer">
                        <p>Copyright &copy;
                            {{env('APP_NAME')}}

                        | Designed by <a rel="nofollow" href="https://wa.me/+2347025753266">Gcoders.</a></p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="assets/js/jquery-2.1.0.min.js"></script>

    <!-- Bootstrap -->
    <script src="assets/js/popper.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>

    <!-- Plugins -->
    <script src="assets/js/owl-carousel.js"></script>
    <script src="assets/js/scrollreveal.min.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/imgfix.min.js"></script>

    <!-- Global Init -->
    <script src="assets/js/custom.js"></script>

</body>
</html>
