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
                        <h2>Hot <em>Deals</em></h2>
                        <img src="assets/images/line-dec.png" alt="car deals">
                        <p>Buy now and pay in monthly installment</p>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4">
                    <div class="trainer-item">
                        <div class="image-thumb">
                            <img src="assets/images/2831460-18-revo.png" alt="2831460-18-revo">
                        </div>
                        <div class="down-content">
                            <span>
                                <del><sup>$</sup>9,350 </del> &nbsp; <sup>$</sup>6,950.00
                            </span>

                            <h4>2002 Chevrolet Avalanche 1500 Crew Cab 4x4 with 5.3L V8</h4>

                            <p>
                                <i class="fa fa-dashboard"></i> Type: Used &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-cube"></i> 5.3-Liter Vortec V8 &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-info"></i> Buy And Pay In Monthly Installment &nbsp;&nbsp;&nbsp;
                            </p>

                            <ul class="social-icons">
                                <li><a href="car-details-chevrolet-avalanche">+ View Car</a></li>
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
                            <img src="assets/images/chevrolet-impala.png" alt="chevrolet-impala ">
                        </div>
                        <div class="down-content">
                            <span>
                                   &nbsp; <sup>$</sup>17,600
                            </span>

                            <h4>Chevrolet Impala</h4>

                            <p>
                                <i class="fa fa-dashboard"></i> 2.5L Inline-4 Gas &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-info-circle"></i> Buy And Pay In Monthly Installment &nbsp;&nbsp;&nbsp;
                            </p>

                            <ul class="social-icons">
                                <li><a href="car-details-chevrolet-impala">+ View Car</a></li>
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
                            <img src="assets/images/honda-crv.png" alt="honder CRV">
                        </div>
                        <div class="down-content">
                            <span>
                                <del><sup>$</sup>24,450 </del> &nbsp; <sup>$</sup>20,450
                            </span>

                            <h4>Honda CRV</h4>

                            <p>
                                <i class="fa fa-dashboard"></i> 190 hp &nbsp;&nbsp;&nbsp;
                                <i class="fa fa-info-circle"></i> Buy And Pay In Monthly Installment &nbsp;&nbsp;&nbsp;
                            </p>

                            <ul class="social-icons">
                                <li><a href="car-details-honda-crv">+ View Car</a></li>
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