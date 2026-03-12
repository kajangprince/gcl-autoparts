<!Doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, shrink-to-fit=no, user-scalable=no">
    <meta name="handheldfriendly" content="yes">
    <meta name="description" content="Buy 2019 Challenger SRT Hellcat...">
    <meta name="keywords" content="2019, Challenger, SRT, Hellcat">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon-16x16.png">
    <link rel="manifest" href="assets/images/site.webmanifest">
   
    <title>2019 Challenger SRT Hellcat</title>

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
                        session_start();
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
                                      <a class='dropdown-item' href='about.php'>About Us</a>
                                      <a class='dropdown-item' href='testimonials.php'>Testimonials</a>
                                      <a class='dropdown-item' href='faq.php'>FAQ</a>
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
    <section class="section section-bg" id="call-to-action" style="background-image: url(assets/attachments/Dodge-Challenger-SRT.jpg)">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="cta-content">
                        <br>
                        <br>
                        <h2><small><del>$2,000</del></small> <em>$1,800</em></h2>
                        <p>2019 Challenger SRT Hellcat</p>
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
                  <img class="d-block w-100" src="assets/attachments/Dodge-Challenger-SRT1.jpg" alt="2019 Challenger SRT Hellcat">
                </div>
                <div class="carousel-item">
                  <img class="d-block w-100" src="assets/attachments/Dodge-Challenger-SRT1.jpg" alt="2019 Challenger SRT Hellcat">
                </div>
                <div class="carousel-item">
                  <img class="d-block w-100" src="assets/attachments/Dodge-Challenger-SRT1.jpg" alt="2019 Challenger SRT Hellcat">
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
                  <li><a href='#tabs-1'><i class="fa fa-info-circle"></i> Part Description</a></li>
                  <li><a href='#tabs-2'><i class="fa fa-hand-o-right"></i> Purchase</a></li>
                </ul>
              </div>
              <div class="col-lg-8">
                <section class='tabs-content' style="width: 100%;">
                  <article id='tabs-1'>
                    <h4>2019 Challenger SRT Hellcat</h4>
                    
                    <p>- Had 5,000 miles it was pulled out <br> -  Comes with throttle body and fuel rail <br> - Adapter plates also available extra                     
                    <br> This was on a 2019 Challenger SRT Hellcat and will fit all chargers/challengers and Chrysler 300C(with the proper mods). </p>
                   </article>
                  <article id='tabs-2'>
                    <h4>2019 Challenger SRT Hellcat</h4>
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
                            <p><a href="mailto:support@gclautoparts.com?subject=Request for installment payment&body=Hello, I want to purchase 2019 Challenger 
                            SRT Hellcat. What is the process of installment payment?">support@gclautoparts.com</a></p>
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