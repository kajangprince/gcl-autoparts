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
    <meta name="description" content="2002 Chevrolet Avalanche 1500 Crew Cab 4x4 with 5.3L V8, Moonroof, Heated/Power Seats & Tow Package...">
    <meta name="keywords" content="2002, Chevrolet, Avalanche, 1500, Crew, Cab, 4x4, with. 5.3L, V8, Moonroof, Heated/Power,
     Seats, tow, Package ">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon-16x16.png">
    <link rel="manifest" href="assets/images/site.webmanifest">
   
    <title>Purchase 2002 Chevrolet Avalanche</title>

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
                              <li><a href='deals'>Deals</a></li>
                              <li><a href='hot-deals' class='active'>Hot deals <sup><img src='assets/images/star.gif'></sup></a></li> 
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
                              <li><a href='index'>Home</a></li>
                              <li><a href='deals' class='active'>Deals</a></li>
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

    <!-- ***** Call to Action Start ***** -->
    <section class="section section-bg" id="call-to-action" style="background-image: url(assets/images/2831460-18-revo.png)">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="cta-content">
                        <br>
                        <br>
                        <h2><em>$8,950</em></h2>
                        <p>Chevrolet Avalanche</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Call to Action End ***** -->

    <!-- ***** Fleet Starts ***** -->
    <section class="section" id="trainers">
        <div class="container">
            <br>
            <br>

            
            <br>
            <br>

            <div class="row" id="tabs">
              <div class="col-lg-4">
                <ul>
                  <li><a href='#tabs-1'><i class="fa fa-cog"></i> Vehicle Specs</a></li>
                  <li><a href='#tabs-2'><i class="fa fa-info-circle"></i> Vehicle Description</a></li>
                  <li><a href='#tabs-4'><i class="fa fa-phone"></i> Contact Details</a></li>
                  <li><a href='#tabs-5'><i class="fa fa-car"></i> Purchase</a></li>
                </ul>
              </div>
              <div class="col-lg-8">
                <section class='tabs-content' style="width: 100%;">
                  <article id='tabs-1'>
                    <h4>Vehicle Specs</h4>

                    <div class="row">
                       <div class="col-sm-6">
                            <label>Type</label>
                            <p>Used Vehicle</p>
                       </div>

                       <div class="col-sm-6">
                            <label>Transmission</label>
                            <p>Automatic</p>
                       </div>

                       <div class="col-sm-6">
                            <label>Engine size</label>
                            <p>5.3-Liter Vortec V8</p>
                       </div>

                       <div class="col-sm-6">
                            <label>Gearbox: </label>
                            <p>Automatic Transmission</p>
                       </div>

                       <div class="col-sm-6">
                            <label>No Of Cylinders</label>
                            <p>8</p>
                       </div>

                       <div class="col-sm-6">
                            <label>Fuel</label>
                            <p>Gasoline</p>
                       </div>

                       <div class="col-sm-6">
                            <label>Engine size</label>
                            <p>1998 - 2993 cc</p>
                       </div>

                       <div class="col-sm-6">
                            <label>Gearbox</label>
                            <p>8-Speed Automatic Transmissio</p>
                       </div>

                       <div class="col-sm-6">
                            <label>Number of seats</label>
                            <p>5 Seater, 4 Seater</p>
                       </div>

                       <div class="col-sm-6">
                            <label>Doors</label>
                            <p>2/4</p>
                       </div>

                       <div class="col-sm-6">
                            <label>Color</label>
                            <p>Black</p>
                       </div>

                       <div class="col-sm-6">
                            <label>Mileage</label>
                            <p>197,881.00</p>
                       </div>
                    </div>
                  </article>
                  <article id='tabs-2'>
                    <h4>Vehicle Description</h4>
                    
                    <p>We have for sale a wonderful 2002 Chevrolet Avalanche 1500 LT Crew Cab 4x4 that looks and drives amazing! 
                      As you can see from the pictures, this Avalanche has been very well-cared for and it looks better than most 
                      trucks with half the miles! If you're not familiar with the Avalanche you should know that if offers the 
                      comfort and roominess of an SUV and all the versatility of a crew cab pickup truck! We know that if you like 
                      the way this truck looks in photos, you will fall in love when you come drive it!</p> 
                   </article>
                  <article id='tabs-4'>
                    <h4>Contact Details</h4>

                    <div class="row">   
                        <div class="col-sm-6">
                            <label>Agent name</label>

                            <p>Daniel</p>
                        </div>
                        <div class="col-sm-6">
                            <label>Want Live Chat?</label>
                            <p>Contact us through the live chat button</p>
                        </div>
                        <div class="col-sm-6">
                            <label>More contact option</label>
                            <p><a href="contact"><i class="fa fa-globe"></i></a></p>
                        </div>
                        <div class="col-sm-6">
                            <label>Email</label>
                            <p><a href="mailto:support@gclautoparts.com">support@gclautoparts.com</a></p>
                        </div>
                    </div>
                  </article>
                  <article id='tabs-5'>
                    <h4>Buy BMW 540</h4>
                    <div class="row">   
                        <div class="col-sm-6">
                            <label>Instant Payment</label>
                            <div class="main-button">
                                <a href="buy-now-login">Buy Now</a>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label>Want to make installment payment?</label>
                            <p>Contact us through the "Chat with Us" button</p>
                        </div>
                        <div class="col-sm-6">
                            <label>Email</label>
                            <p><a href="mailto:support@gclautoparts.com">support@gclautoparts.com</a></p>
                        </div>
                    </div>
                  </article>
                </section>
              </div>
            </div>
        </div>
    </section>
    <!-- ***** Fleet Ends ***** -->
    
    <!-- ***** Footer Start ***** -->
      <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p>
                    Copyright &copy; <script>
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