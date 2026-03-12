<?php
session_start();
?>

<!Doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, shrink-to-fit=no, user-scalable=no">
    <meta name="handheldfriendly" content="yes">
    <meta name="description" content="Best car dealer and Auto Parts...">
    <meta name="keywords" content="GCL, GLC, autoparts, parts, auto, car, dealer, USA, america, cheap, vehicles, deals">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon-16x16.png">
    <link rel="manifest" href="assets/images/site.webmanifest">
   
    <title>GCL Auto Parts | Best Car Dealer in Town</title>

    <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">
   
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css">

    <link rel="stylesheet" href="assets/css/style.css">

    </head>
    
    <body>
    
    <!-- ***** Preloader Start ***** -->
    <div id="js-preloader" class="js-preloader">
      <div class="preloader-inner">
        <span class="dot"></span>
        <div class="dots">
          <span></span>
          <span></span>
          <span></span>
        </div>
      </div>
    </div>
    <!-- ***** Preloader End ***** -->
    
    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <?php
                        if(isset($_SESSION['email'])){
                          
                          echo"<!-- ***** Logo Start ***** -->
                          <a href='index' class='logo'>GCL Auto<em> Parts</em></a>
                          <!-- ***** Logo End ***** -->
                          <!-- ***** Menu Start ***** -->
                          <ul class='nav'>
                              <li><a href='deals' class='active'>Deals</a></li>
                              <li><a href='hot-deals'>Hot deals <sup><img src='assets/images/star.gif'></sup></a></li> 
                              <li><a href='logout'>Logout</a></li> 
                          </ul>        
                          <a class='menu-trigger'>
                              <span>Menu</span>
                          </a>";

                        }else{
                          echo"<!-- ***** Logo Start ***** -->
                          <a href='index' class='logo'>GCL Auto<em> Parts</em></a>
                          <!-- ***** Logo End ***** -->
                          <!-- ***** Menu Start ***** -->
                          <ul class='nav'>
                              <li><a href='index' class='active'>Home</a></li>
                              <li><a href='deals'>Deals</a></li>
                              <li class='dropdown'>
                                  <a class='dropdown-toggle' data-toggle='dropdown' href='#' role='button' aria-haspopup='true' aria-expanded='false'>About</a>
                                
                                  <div class='dropdown-menu'>
                                      <a class='dropdown-item' href='about'>About Us</a>
                                      <a class='dropdown-item' href='testimonials'>Testimonials</a>
                                      <a class='dropdown-item' href='faq'>FAQ</a>
                                  </div>
                              </li>
                              <li><a href='contact'>Contact</a></li> 
                              <li><a href='login'>Login</a></li> 
                              <li><a href='signup'>Signup</a></li> 
                          </ul>        
                          <a class='menu-trigger'>
                              <span>Menu</span>
                          </a>";
                        }

                        ?>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->  

    <!-- ***** Main Banner Area Start ***** -->
    <div class="main-banner" id="top">
        <video autoplay muted loop id="bg-video">
            <source src="assets/images/video.mp4" type="video/mp4" />
        </video>

        <div class="video-overlay header-text">
            <div class="caption">
                <h2>Best <em>car dealer</em> and Auto Parts!</h2>
                <div class="main-button">
                    <a href="contact">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
    <!-- ***** Main Banner Area End ***** -->

   <!-- ***** Cars Starts ***** -->
    <section class="section" id="trainers">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading">
                        <h2>Featured <em>Cars/Parts</em></h2>
                        <img src="assets/images/line-dec.png" alt="">
                        <p>The Best Deals for Cars, Tires, Oil, Brakes, Vehicle Service and More.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="assets/images/bmw540.png" alt="Bmw Z8">
                        </div>
                        <div class="down-content">
                            <span>
                                <del><sup>$</sup>36,998 </del> &nbsp; <sup>$</sup>34,998
                            </span>

                            <h4>BMW 540</h4>

                            <p>
                                <i class="fa fa-dashboard"></i> 0-60 mph in 4.6 seconds &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-cube"></i> 4.4-litre V8 &nbsp;&nbsp;&nbsp;
                            </p>

                            <ul class="social-icons">
                                <li><a href="car-details-bmw540">+ View Car</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4"> 
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="assets/attachments/Dodge-Challenger-SRT.jpg" alt="2019 Challenger SRT Hellcat">
                        </div>
                        <div class="down-content">
                            <span>
                                <del><sup>$</sup>2000 </del> &nbsp; <sup>$</sup>1800
                            </span>

                            <h4>2019 Challenger SRT Hellcat</h4>

                            <p>
                                <i class="fa fa-info-circle"></i> Had 5,000 miles before it was pulled out. 
                                Comes with throttle body and fuel rail. &nbsp;&nbsp;&nbsp;
                            </p>

                            <ul class="social-icons">
                                <li><a href="part-details-challenger-srt">+ View part</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="assets/attachments/factory-reproduction-hellcat.jpg" alt="New Factory Reproduction Hellcat 2 style rims">
                        </div>
                        <div class="down-content">
                            <span>
                                <del><sup>$</sup>850 </del> &nbsp; <sup>$</sup>800
                            </span>

                            <h4>Hellcat 2 Style Rims</h4>

                            <p>
                                <i class="fa fa-info-circle"></i> 2 style rims. 4 of them never mounted. rims only.  &nbsp;&nbsp;&nbsp;
                            </p>

                            <ul class="social-icons">
                                <li><a href="part-details-factory-reproduction-hellcat">+ View Part</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="assets/attachments/catalytic-converter.png" alt="Catalytic Converter">
                        </div>
                        <div class="down-content">
                            <span>
                                 &nbsp; <sup>$</sup>542
                            </span>

                            <h4>MagnaFlow California CARB Compliant Universal Catalytic Converter 2.25in 408005</h4>

                            <p>
                                <i class="fa fa-dashboard"></i> 5 Year Warranty &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-cube"></i> Body Length 9in &nbsp;&nbsp;&nbsp;
                            </p>

                            <ul class="social-icons">
                                <li><a href="javascript:void(0)"><del>+ View Part</del></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="assets/attachments/gearbox.png" alt="Planetary Gearbox Nema 34 Gear">
                        </div>
                        <div class="down-content">
                            <span>
                                &nbsp; <sup>$</sup>120
                            </span>

                            <h4>Planetary Gearbox Nema 34 Gear</h4>

                            <ul class="social-icons">
                                <li><a href="part-details-planetary-gearbox">+ View Part</a></li> 
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="assets/images/bmwm3.jpg" alt="">
                        </div>
                        <div class="down-content">
                            <span>
                                <del><sup>$</sup>177,500 </del> &nbsp; <sup>$</sup>172,500
                            </span>

                            <h4>2023 BMW M3 Competition xDrive Sedan AWD 4 Door Sedan 6cyl. Gasoline</h4>

                            <p>
                                <i class="fa fa-dashboard"></i> Mileage: 3328 &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-cube"></i> 6 cylinders &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-cube"></i> Model: M3 &nbsp;&nbsp;&nbsp;
                            </p>

                            <ul class="social-icons">
                                <li><a href="car-details-bmw-m3">+ View Car</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
         </div>

            <br>

            <div class="main-button text-center">
                <a href="deals">View More Cars & Parts</a>
            </div>
        </div>
    </section>
    <!-- ***** Cars Ends ***** -->

    <section class="section section-bg" id="schedule" style="background-image: url(assets/images/about-fullscreen-1-1920x700.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading dark-bg">
                        <h2>Read <em>About Us</em></h2>
                        <img src="assets/images/line-dec.png" alt="about gcl auto parts">
                        <p>Our commitment to innovation and iconic customer experiences have made us the nation’s largest retailer of new and used cars.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="cta-content text-center">
                        <p>As the original disruptor of the automotive industry, our “no-haggle” prices transformed car buying and selling from a stressful, dreaded event into the honest, straightforward experience all people deserve.</p>

                        <p>Today, our customers have the ability to buy completely on their terms, whether that’s online, in the store, or using a seamless combination of both. </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ***** Blog Start ***** -->
    <section class="section" id="our-classes">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading">
                        <h2>Read our <em>Blog</em></h2>
                        <img src="assets/images/line-dec.png" alt="">
                        <p>Read the latest car news in our blog.</p>
                    </div>
                </div>
            </div>
            <div class="row" id="tabs">
              <div class="col-lg-4">
                <ul>
                  <li><a href='#tabs-1'>Volkswagen Golf R 333 is high-power, limited-edition forbidden fruit.</a></li>
                  <li><a href='#tabs-2'>Audi Boss Suggests The TT Won't Get A New Generation.</a></li>
                  <li><a href='#tabs-3'>I bought a Tesla. Here's why. <em style="font-size:13px">Yes, you can enjoy the car without drinking the Kool-Aid</em></a></li>
                  <div class="main-rounded-button"><a href="dashboard">Read More</a></div>
                </ul>
              </div>
              <div class="col-lg-8">
                <section class='tabs-content'>
                  <article id='tabs-1'>
                    <img src="assets/images/blog-image-1-940x460.jpg" alt="">
                    <h4>Volkswagen Golf R 333 is high-power, limited-edition forbidden fruit.</h4>

                    <p><i class="fa fa-user"></i> Ronan Glon  &nbsp;|&nbsp; <i class="fa fa-calendar"></i> 31.05.2023 10:10 &nbsp;|&nbsp; <i class="fa fa-comments"></i>  15 comments</p>

                    <p>Limited to 333 units globally, the Volkswagen Golf R 333 builds on the regular-production model with a more powerful engine, a racing-derived exhaust system, and several specific model-styling cues.</p>
                    <div class="main-button">
                        <a href="dashboard">Continue Reading</a>
                    </div>
                  </article>
                  <article id='tabs-2'>
                    <img src="assets/images/blog-image-2-940x460.jpg" alt="">
                    <h4>Audi Boss Suggests The TT Won't Get A New Generation.</h4>
                    <p><i class="fa fa-user"></i> Daniel &nbsp;|&nbsp; <i class="fa fa-calendar"></i> 27.07.2020 20:10 &nbsp;|&nbsp; <i class="fa fa-comments"></i>  2 comments</p>
                    <p>As much as car enthusiasts love the TT, the fact of the matter is crossovers and SUVs have taken over. That’s why Audi’s high-riding portfolio is bigger than ever, with room to grow considering there’s a Q4 on the horizon and maybe a Q9 further down the line. As for the sleek Tourist Trophy, its future doesn’t look too bright, at least not using the current two-door formula with barely useable rear seats.</p>
                    <div class="main-button">
                        <a href="dasboard">Continue Reading</a>
                    </div>
                  </article>
                  <article id='tabs-3'>
                    <img src="assets/images/blog-image-3-940x460.jpg" alt="">
                    <h4>I bought a Tesla. Here's why.<br>
                    <span style="font-size:14px"><em>Yes, you can enjoy the car without drinking the Kool-Aid</em></span></h4>
                    <p><i class="fa fa-user"></i> John Emi &nbsp;|&nbsp; <i class="fa fa-calendar"></i> 2.06.2023 1:10 &nbsp;|&nbsp; <i class="fa fa-comments"></i>  5 comments</p>
                    <p>I bought a Tesla. A base rear-drive Model 3 to be specific, in white. The only option I selected was the white interior, which matches quite well with the slightly pearlescent exterior hue in my humble opinion. Now, before I go any further, I’d just like to point out that this is a product, not a statement.</p>
                    <div class="main-button">
                        <a href="dashboard">Continue Reading</a>
                    </div>
                  </article>
                </section>
              </div>
            </div>
        </div>
    </section>
    <!-- ***** Blog End ***** -->

    <!-- ***** Call to Action Start ***** -->
    <section class="section section-bg" id="call-to-action" style="background-image: url(assets/images/banner-image-1-1920x500.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="cta-content">
                        <h2>Send us a <em>message</em></h2>
                        <p>You can always reach out to us for help and other inquiries.</p>
                        <div class="main-button">
                            <a href="contact">Contact us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Call to Action End ***** -->

    <!-- ***** Testimonials Item Start ***** -->
    <section class="section" id="features">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading">
                        <h2>Read our <em>Testimonials</em></h2>
                        <img src="assets/images/line-dec.png" alt="waves">
                        <p>This is what other buyers have to say</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <ul class="features-items">
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="First One">
                            </div>
                            <div class="right-content">
                                <h4>Laniya from Aurora, IL<br>
                                <span style="font-size:14px;"><em>May 24, 2022</em></span></h4>
                                <p><em>&ldquo;Decent cars, smooth. Sold me a nice car, allowed me to test drive on my own with no hassle and or stress.&ldquo;</em></p>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="First One">
                            </div>
                            <div class="right-content">
                                <h4>Amanda from Los Angeles, CA<br>
                                <span style="font-size:14px;"><em>August 29, 2021</em></span></h4>
                                <p><em>&ldquo;Daniel was great. He listened to us, didn't try to pressure us and we were able to get a car.&ldquo;</em></p>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="First One">
                            </div>
                            <div class="right-content">
                                <h4>Deive from Tampa, FL<br>
                                <span style="font-size:14px;"><em>May 24, 2022</em></span></h4>
                                <p><em>&ldquo;The staff were very helpful and not pushy at all, they made everything extremely easy and fast.&ldquo;</em></p>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="second one">
                            </div>
                            <div class="right-content">
                                <h4>Jacqueline from Chicago IL<br>
                                <span style="font-size:14px;"><em>December 4, 2021</em></span></h4>
                                <p><em>&ldquo;I have bought 4 or 5 cars from you and they have been very trustworthy vehicles.&ldquo;</em></p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <ul class="features-items">
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="fourth muscle">
                            </div>
                            <div class="right-content">
                                <h4>Candelario from Anchorage, AK<br>
                                <span style="font-size:14px;"><em>December 4, 2022</em></span></h4>
                                <p><em>&ldquo;This our second time buying a car here. Danny is great to work with. We haven’t had any issues .&ldquo;</em></p>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="training fifth">
                            </div>
                            <div class="right-content">
                                <h4>From Columbus, Ohio<br>
                                <span style="font-size:14px;"><em>January 4, 2023</em></span></h4>
                                <p><em>&ldquo;Please keep up a good customer service! Thank you Daniel and your team.&ldquo;</em></p>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="training fifth">
                            </div>
                            <div class="right-content">
                                <h4>Elizabeth from Montgomery, AL<br>
                                <span style="font-size:14px;"><em>March 26, 2023</em></span></h4>
                                <p><em>&ldquo;This was my first time buying a car and you guys made it so much easier for me.&ldquo;</em></p>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="left-icon">
                                <img src="assets/images/features-first-icon.png" alt="training fifth">
                            </div>
                            <div class="right-content">
                                <h4>Benjamin from Columbus, Ohio<br>
                                <span style="font-size:14px;"><em>June 1, 2023</em></span></h4>
                                <p><em>&ldquo;I loved the fact that there was a quick answer to all my questions. Thanks GCL Auto Parts. &ldquo;</em></p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <br>

            <div class="main-button text-center">
                <a href="testimonials">Read More</a>
            </div>
        </div>
    </section>
    <!-- ***** Testimonials Item End ***** -->
    
    <!-- ***** Footer Start ***** -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p>
                    &copy; <script>
                    document.write(new Date().getFullYear());
                  </script>, GCL AUTO PARTS</a>
                    </p>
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
    <script src="assets/js/scrollreveal.min.js"></script>
    <script src="assets/js/waypoints.min.js"></script>
    <script src="assets/js/jquery.counterup.min.js"></script>
    <script src="assets/js/imgfix.min.js"></script> 
    <script src="assets/js/mixitup.js"></script> 
    <script src="assets/js/accordions.js"></script>
    
    <!-- Global Init -->
    <script src="assets/js/custom.js"></script>

    <script src="//code.tidio.co/v4uz13ptbqrrwdwiv6q1rpbevm1fhbwg.js" async></script>

  </body>
</html>