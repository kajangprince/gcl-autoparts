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
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
   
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

    <!-- Modal -->
    <div class="modal fade" id="myModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" style="text-transform:capitalize; font-size:15px">Preparing payment info!</h5>                                                                            
                                
            </div>
            <div class='modal-body text-center'>  
            <div class='' style='font-size:15px'>Contact support for payment info through live chat or support email
            </div>
            <div class=''><a href="mailto:support@gclautoparts.com" class="btn btn-social-icon btn-email"><i class="fa fa-envelope" style="color:red"></i></a></div>
            <span class='loader'>
            <img src='assets/images/initiating-transaction.gif' style='width:100px'>
            </span>                                
            <h1 style='font-size:14px'><em>***<span style='text-transform:capitalize'>
            </span>Buy now make full payment later***</em>
            </h1>
            </div>            
            </div>
        </div>
        </div>


    <!-- ***** Fleet Starts ***** -->
    <section class="section" id="trainers">
        <div class="container">
            <br>
            <br>
            <div class="contact-form"> 
    
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="section-heading">
                        <h2>Featured <em>Cars/Parts</em></h2>
                        <img src="assets/images/line-dec.png" alt="car deals">
                        <p>The Best Deals for cars, autoparts and More.</p>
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
                                <li><div class="main-button">
                                <a href="buy-now-login" data-toggle="modal" data-target="#myModal">Buy Now</a>
                                </div></li>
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
                                <li><div class="main-button">
                                <a href="buy-now-login" data-toggle="modal" data-target="#myModal">Buy Now</a>
                                </div></li>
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
                                <li><div class="main-button">
                                <a href="buy-now-login" data-toggle="modal" data-target="#myModal">Buy Now</a>
                                </div></li>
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
                                <li><div class="main-button">
                                <a href="buy-now-login" data-toggle="modal" data-target="#myModal">Buy Now</a>
                                </div></li>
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
                                <li><div class="main-button">
                                <a href="buy-now-login" data-toggle="modal" data-target="#myModal">Buy Now</a>
                                </div></li>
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
                                <li><div class="main-button">
                                <a href="buy-now-login" data-toggle="modal" data-target="#myModal">Buy Now</a>
                                </div></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>


                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="assets/attachments/carbon-fibre-steering.jpg" alt="carbon-fibre-steering">
                        </div>
                        <div class="down-content">
                            <span>
                                 &nbsp; <sup>$</sup>504
                            </span>

                            <h4>Custom Modification Carbon Fiber Steering wheel For Dodge Charger Challenger/Available for all car models</h4>

                            <p>
                                <i class="fa fa-dashboard"></i> Benefits: Qick refunds on orders under $1,000 &nbsp;&nbsp;&nbsp;
                            </p>

                            <ul class="social-icons">
                                <li><a href="javascript:void(0)"><del>+ View Part</del></a></li>
                                <li><div class="main-button">
                                <a href="buy-now-login" data-toggle="modal" data-target="#myModal">Buy Now</a>
                                </div></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="assets/attachments/fit-catalytic-converter.jpg" alt="fit-catalytic-converter">
                        </div>
                        <div class="down-content">
                            <span>
                                &nbsp; <sup>$</sup>622
                            </span>

                            <h4>MagnaFlow OEM Grade Federal EPA Compliant Direct Fit Catalytic Converter 49322</h4>

                            <ul class="social-icons">
                                <li><a href="javascript:void(0)"><del>+ View Part</del></a></li>                              
                                <li><div class="main-button">
                                <a href="buy-now-login" data-toggle="modal" data-target="#myModal">Buy Now</a>
                                </div></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="assets/attachments/spoiler.png" alt="spoilers and wings">
                        </div>
                        <div class="down-content">
                            <span>
                                Starting from <sup>$</sup>131
                            </span>

                            <h4>Spoiler and wings available for all car models</h4>

                            <p>
                                <i class="fa fa-dashboard"></i> Avaiable for all car models &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-cube"></i> Price not fixed &nbsp;&nbsp;&nbsp;
                            </p>

                            <ul class="social-icons">
                                <li><a href="javascript:void(0)"><del>+ View Part</del></a></li>     
                                <li><div class="main-button">
                                <a href="buy-now-login" data-toggle="modal" data-target="#myModal">Buy Now</a>
                                </div></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <br>
                
            <nav>
              <ul class="pagination pagination-lg justify-content-center">
                <li class="page-item">
                 <div class="alert alert-info">We have other amazing offers &#127881;. Our suppliers have most of the cars 
                 and parts and are waiting to hear from you. Contact us to view more offers.</div>
                </li>
              </ul>
            </nav>
            <nav>
              <ul class="pagination pagination-lg justify-content-center">
                <li class="page-item">
                  <a class="page-link" href="javascript:void(0)" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                    <span class="sr-only">Previous</span>
                  </a>
                </li>
                <li class="page-item"><a class="page-link" href="javascript:void(0)">1</a></li>
                <li class="page-item"><a class="page-link" href="javascript:void(0)">2</a></li>
                <li class="page-item"><a class="page-link" href="javascript:void(0)">3</a></li>
                <li class="page-item">
                  <a class="page-link" href="javascript:void(0)" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                    <span class="sr-only">Next</span>
                  </a>
                </li>
              </ul>
            </nav>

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