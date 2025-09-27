<?php 
    session_start();
    include_once("connect.php");

    if (isset($_POST['btnlogin'])) {
        // code...
         $email=$_POST['txtemail'];
         $password=$_POST['txtpassword'];

        $sql_check="SELECT * FROM tblcustomer
            WHERE email='$email'
            AND password='$password'
            "; 
            $qry_check=mysqli_query($conn,$sql_check);
            $count_check=mysqli_num_rows($qry_check);

            if ($count_check > 0) {
                $row=mysqli_fetch_array($qry_check);
                 $_SESSION['CustomerID']=$row['customer_id'];
                 $_SESSION['aname']=$row['Name'];

                echo "<script>window.alert('Success');
                    window.location.href='shop.php';
                </script>";// code...
            }

            else {
                echo "<script>window.alert('Fail');</script>";
                // code...
            }
        
    }
    

 ?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>
		Beauty & Cosmetic Store
	</title>
    <link rel="shortcut icon" href="img/make-up.ico" type="">
    <script type="text/javascript">
            function display_c(){
       var refresh=1000; // Refresh rate in milli seconds
       mytime=setTimeout('display_ct()',refresh)
    }

    function display_ct() {
      var CDate = new Date()
      var NewDate=CDate.toDateString(); 
      NewDate = NewDate + " - " + CDate.toLocaleTimeString();
      document.getElementById('ct').innerHTML = NewDate;
      display_c();
    }
    </script>
<!-- - ----plugin----- --> -->
<link rel="apple-touch-icon" href="img/apple-icon.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/templatemo.css">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" href="css/custom.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Load fonts style after rendering the layout styles -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;700;900&display=swap">
    <link rel="stylesheet" href="css/fontawesome.css">
<!-- ----plugin----- -->

</head>

<body onload="display_ct();">
    <span id="ct"></span>
 <!-- Start Header -->
    
	<nav class="navbar navbar-expand-md navbar-dark bg-dark site-navbar">
		<div class="container d-flex justify-content-between align-items-center">
			<a class="navbar-brand site-logo" href="index.html#">
				<h2><span>Beauty</span>Diary</h2>
				<p>Cosmetics Sales</p>
			</a>
			<button class="navbar-toggler d-lg-none btn-success" type="button" data-toggle="collapse" data-target="#collapsibleNavId" aria-controls="collapsibleNavId"
				aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>
				<!-- Main menu -->
            <div class="align-self-center collapse navbar-collapse flex-fill  d-lg-flex justify-content-lg-between" id="collapsibleNavId">
                <div class="flex-fill">
            				<ul class="nav navbar-nav ml-auto mt-2 mt-lg-0 ">
            					<li class="nav-item">
            						<a class="nav-link" href="index.html">HOME</a>
            					</li>
            					<li class="nav-item">
            						<a class="nav-link" href="blog.html">BLOG</a>
            					</li>
                                <li class="nav-item">
                                    <a class="nav-link" href="customer_reg.php">CustomerREG</a>
                                </li>
            					<li class="nav-item">
                                    <a class="nav-link" href="logout.php">LOGOUT</a>
                                </li>
                            </ul>
                </div>
                    <div class="navbar align-self-center d-flex">
                        <div class="d-lg-none flex-sm-fill mt-3 mb-4 col-7 col-sm-auto pr-3">
                            <div class="input-group">
                                <input type="text" class="form-control" id="inputMobileSearch" placeholder="Search ...">
                                <div class="input-group-text">
                                    <i class="fa fa-fw fa-search"></i>
                                </div>
                            </div>
                        </div>
                        <a class="nav-icon d-none d-lg-inline" href="#" data-bs-toggle="modal" data-bs-target="#templatemo_search">
                            <i class="fa fa-fw fa-search fa-2x text-light mr-2"></i>
                        </a>
                        <a class="nav-icon position-relative text-decoration-none" href="#">
                            <i class="fa fa-fw fa-cart-arrow-down fa-2x text-light mr-1"></i>
                            <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark">7</span>
                        </a>
                        <a class="nav-icon position-relative text-decoration-none" href="#">
                            <i class="fa fa-fw fa-user fa-2x text-light mr-3"></i>
                            <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark">+99</span>
                        </a>
                    </div>
            </div>
		</div>
	</nav>
   
	<!-- End Header -->

 <!-- Contact Page -->
     <section class="contact-page-section">
      <div class="container">
            
            <div class="inner-container">
              <div class="row clearfix">
                
                  <!--Form Column-->
                    <div class="form-column col-md-8 col-sm-12 col-xs-12">
                      <div class="inner-column">
                          
                            <!--Contact Form-->
                            <div class="contact-form">
                                <form method="post" action="#" id="contact-form">
                                    <div class="row clearfix">
                                        <div class="form-group col-md-12 col-sm-12 co-xs-12">
                                            <input type="email" name="txtemail" value="" placeholder="Cutomer-Email" required>
                                        </div>


                                        <div class="form-group col-md-12 col-sm-12 co-xs-12">
                                            <input type="password" name="txtpassword" value="" placeholder="password" required>
                                        </div>
                                        
                                        <div class="form-group col-md-12 col-sm-12 co-xs-12">

                                            <button type="submit" name="btnlogin" class="theme-btn btn-style-one">Login</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <!--End Contact Form-->
                            
                        </div>
                    </div>
                    
                    <!--Info Column-->
                  
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </section>

        <!-- Contact page end -->
    <!-- Start Footer -->

    <footer class="bg-black" id="tempaltemo_footer">
        <div class="container">
            <div class="row  text-light mb-4 border-bottom pb-3 border-light">
                <div class="col-12 mb-3 pt-5 text-light">
                    <div class="w-100 my-3 border-top border-light"></div>
                </div>
                <div class="col-auto me-auto">
                    <h1 class="text-uppercase color-light">sign up for our newsletter</h1><p>Want to be informed about the latest novelties and updates?Subscribe now!</p>
                </div>
                
                    <div class="col-auto pt-2">
                        <div class="header__nav__footer">
                        <label class="sr-only" for="subscribeEmail">Email address</label>
                            <div class="input-group mb-2">
                                <a class="text-light text-decoration-none pt-2" target="_blank" href="http://email.com/"><i class="fa fa-envelope fa-fw" style="font-size: 30px; padding-top: -2px;" ></i></a>
                                <input type="text" class="form-control bg-dark border-light text-white" id="subscribeEmail" placeholder="Email address">
                                <button type="Subscribe" class="input-group-text btn-success text-light">Subscribe</button>         
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    

        <div class="container">
            <div class="row">
                <div class="col-md-4 pt-5">
                    <h2 class="h2 text-success  pb-4 border-light logo">ABOUT</h2>
                    <p class="text-justify text-light">If you need to get high quality cosmetics at affordable prices, Chantalle is the right place for you! Here you can find wide assortment of world famous brands and find what you need. Our mission is to deliver every woman a piece of beauty to make her happy and to highlight her beauty and personal individuality by means of cosmetics.</p>
                </div>

                <div class="col-md-2 pt-5">
                    <h2 class="h2 text-success pb-3">PAGES</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none" href="#">Home</a></li>
                        <li><a class="text-decoration-none" href="#">Blog</a></li>
                        <li><a class="text-decoration-none" href="#">Shop</a></li>
                        <li><a class="text-decoration-none" href="#">Gallery</a></li>
                        <li><a class="text-decoration-none" href="#">Contact us</a></li>
                    </ul>
                </div>

                <div class="col-md-3 pt-5">
                    <h2 class="h2 text-success pb-3 ">Further Info</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none" href="#">About Us</a></li>
                        <li><a class="text-decoration-none" href="#">Shop Locations</a></li>
                        <li><a class="text-decoration-none" href="#">FAQs</a></li> 
                    </ul>
                </div>

                <div class="col-md-3 pt-5">
                    <h2 class="h2 text-success pb-3 ">COLLECTIONS</h2>
                    <ul class="list-unstyled text-light footer-link-list">
                        <li><a class="text-decoration-none" href="#">Cleansing</a></li>
                        <li><a class="text-decoration-none" href="#">Toning</a></li>
                        <li><a class="text-decoration-none" href="#">Hydrating</a></li>
                        <li><a class="text-decoration-none" href="#">Purifying</a></li>
                        <li><a class="text-decoration-none" href="#">Smoothing</a></li>
                        <li><a class="text-decoration-none" href="#">Nourishing</a></li>
                        <li><a class="text-decoration-none" href="#">Illuminating</a></li>
                        <li><a class="text-decoration-none" href="#">Exfoliation</a></li>
                        <li><a class="text-decoration-none" href="#">Mask</a></li> 
                    </ul>
                </div>

            </div>

            <div class="row text-light mb-4">
                <div class="col-12 mb-3">
                    <div class="w-100 my-3 border-top border-light"></div>
                </div>
                <div class="col-auto me-auto">
                    <ul class="list-inline text-left footer-icons">
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="http://facebook.com/"><i class="fab fa-facebook-f fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://www.instagram.com/"><i class="fab fa-instagram fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://twitter.com/"><i class="fab fa-twitter fa-lg fa-fw"></i></a>
                        </li>
                        <li class="list-inline-item border border-light rounded-circle text-center">
                            <a class="text-light text-decoration-none" target="_blank" href="https://www.linkedin.com/"><i class="fab fa-linkedin fa-lg fa-fw"></i></a>
                        </li>
                    </ul>     
                </div>
                <div class="col-auto">
                        <p class="text-left text-light"><strong>Beauty Diary</strong> <a rel="sponsored" href="#">cosemtic</a>|
                            Copyright &copy; "All rights reserved."
                        </p>
                    </div>             
            </div>
        </div>
    </footer>
    <!-- End Footer -->

<!-- Start Script -->
    <script src="js/jquery-1.11.0.min.js"></script>
    <script src="js/jquery-migrate-1.2.1.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/templatemo.js"></script>
    <script src="js/custom.js"></script>
    <script src="js/jquery-3.2.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- End Script -->
</body>
</html>