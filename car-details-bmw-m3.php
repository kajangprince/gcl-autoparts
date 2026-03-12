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
    <meta name="description" content="Bayerische Motoren Werke (BMW) M3, 4.4-litre V8 engine...">
    <meta name="keywords" content="BMW, Bayerische, Motoren, Werke">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon-16x16.png">
    <link rel="manifest" href="assets/images/site.webmanifest">
   
    <title>Purchase BMW M3 4.4-litre V8 engine</title>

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
    
    <!-- ***** Call to Action Start ***** -->
    <section class="section section-bg" id="call-to-action" style="background-image: url(assets/images/bmwm3.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="cta-content">
                        <br>
                        <br>
                        <h2><small><del>$177,500</del></small> <em>$172,500</em></h2>
                        <p>Bayerische Motoren Werke (BMW) M3</p>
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

            <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
              <ol class="carousel-indicators">
                <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
                <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
              </ol>
              <div class="carousel-inner">
                <div class="carousel-item active">
                  <img class="d-block w-100" src="assets/images/bmwm3-part1.jpg" alt="BMW M3 First slide">
                </div>
                <div class="carousel-item">
                  <img class="d-block w-100" src="assets/images/bmwm3-part2.jpg" alt="BMW M3 Second slide">
                </div>
                <div class="carousel-item">
                  <img class="d-block w-100" src="assets/images/bmwm3-part3.jpg" alt="BMW M3 Third slide">
                </div>
              </div>
              <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
              </a>
              <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
              </a>
            </div>
            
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
                            <p>New vehicle</p>
                       </div>

                       <div class="col-sm-6">
                            <label>Transmission</label>
                            <p>Automatic</p>
                       </div>

                       <div class="col-sm-6">
                            <label> Model</label>
                            <p>BMW M3</p>
                       </div>

                       <div class="col-sm-6">
                            <label>Max Torque</label>
                            <p>350Nm@1450-4800rpm</p>
                       </div>

                       <div class="col-sm-6">
                            <label>No Of Cylinders</label>
                            <p>6</p>
                       </div>

                       <div class="col-sm-6">
                            <label>Fuel</label>
                            <p>Gasoline</p>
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
                            <p>Green - <small>other colors available</small></p>
                       </div>
                    </div>
                  </article>
                  <article id='tabs-2'>
                    <h4>Vehicle Description</h4>
                    
                    <p>- VIN #: **********FN31959 <br> - Make: BMW <br> - Model: M3 <br> - Year: 2023 <br> - Mileage: 3328 <br> - Exterior Color: Green <br> - Interior Color: Black <br> - Drivetrain: AWD <br> - Engine: 6 cylinders.</p> 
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
                    <h4>Buy BMW M3</h4>
                    <div class="row">   
                        <div class="col-sm-6">
                            <label>Instant Payment</label>
                            <div class="main-button">
                                <li><div class="main-button">
                                <a href="buy-now-login" data-toggle="modal" data-target="#myModal">Buy Now</a>
                            </div></li>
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