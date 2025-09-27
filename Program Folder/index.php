<?php 
    session_start();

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
            					<li class="nav-item active">
            						<a class="nav-link" href="index.php" >HOME</a>
            					</li>
            					<li class="nav-item">
            						<a class="nav-link" href="blog.php">BLOG</a>
            					</li>
            					<li class="nav-item">
            						<a class="nav-link" href="shop.php">Shop</a>
                                    
            					</li>
                                <li class="nav-item">
                                    <a class="nav-link" href="gallery.php">Gallery</a>
                                </li>
            					<li class="nav-item">
                                    <a class="nav-link" href="contact.php">Contact Us</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="aboutus.php">About Us</a>
                                </li>
                                <?php 
                                  if (isset($_SESSION['CustomerID'])) { 

                                    ?>
                                    <li class="nav-item"><a href="customerlogout.php" class="nav-link">Logout</a></li>
                                    <?php 
                                    // code..
                                  
                                    
                                                }
                                                else {
                                     ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="customerlogin.php">CustomerLogin</a>
                                </li>
                                <?php
                                    }
                                ?>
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
                        <a class="nav-icon position-relative text-decoration-none" href="customer_reg.php">
                            <i class="fa fa-fw fa-user fa-2x text-light mr-3"></i>
                            <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark">+99</span>
                        </a>
                    </div>
            </div>
		</div>
	</nav>
   
	<!-- End Header -->

<!-- Hero Section -->
<div id="template-mo-hero-carousel" class="carousel slide" data-bs-ride="carousel">
        <ol class="carousel-indicators">
            <li data-bs-target="#template-mo-hero-carousel" data-bs-slide-to="0" class="active"></li>
            <li data-bs-target="#template-mo-hero-carousel" data-bs-slide-to="1"></li>
            <li data-bs-target="#template-mo-hero-carousel" data-bs-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="img/slider(1).jpg" alt="">
                        </div>
                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left align-self-center">
                                <h1 class="h1 text-info text-center"><b>BEST MAKEUP<br> SECRETS & <br>LOOKS FOR <br>A DATE NIGHT</b></h1>
                                <p>
                                    <a href="">
                                    <button type="button" class="btn btn-dark ">
                                    DISCOVER NOW
                                    </button></a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item" style="background-color: #fcf0cc;">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="img/slider(2).jpg" alt="">
                        </div>
                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left align-self-center">
                                <h1 class="h1 text-info text-center"><b>BEST TIPS<br> TO ACHIEVE <br>PERFECT <br>WINTER FACE</b></h1>
                                <p>
                                    <a href="">
                                    <button type="button" class="btn btn-dark ">
                                    DISCOVER NOW
                                    </button></a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item" style="background-color: #e8e5da;">
                <div class="container">
                    <div class="row p-5">
                        <div class="mx-auto col-md-8 col-lg-6 order-lg-last">
                            <img class="img-fluid" src="img/slider(3).jpg" alt="">
                        </div>
                        <div class="col-lg-6 mb-0 d-flex align-items-center">
                            <div class="text-align-left align-self-center">
                                <h1 class="h1 text-info text-center"><b>FAN FAVE<br> LIPPIES IN NEW & <br>SUPER RICH <br>COLORS</b></h1>
                                <p>
                                    <a href="">
                                    <button type="button" class="btn btn-dark ">
                                    DISCOVER NOW
                                    </button></a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev text-decoration-none w-auto ps-3" href="#template-mo-hero-carousel" role="button" data-bs-slide="prev">
            <i class="fas fa-chevron-left"></i>
        </a>
        <a class="carousel-control-next text-decoration-none w-auto pe-3" href="#template-mo-hero-carousel" role="button" data-bs-slide="next">
            <i class="fas fa-chevron-right"></i>
        </a>
    </div>
<!-- Hero section end-->

<!-- Start Categories  -->
<div class="categories-shop">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="shop-cat-box">
                    <img class="img-fluid" src="img/Eye-reviving-dark-circle-concealer-beige-chair (4).jpg" alt="" />
                    <a class="btn hvr-hover" style="background-color: #fcf0cc;" href="#">FACE MAKEUP</a>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="shop-cat-box">
                    <img class="img-fluid" src="img/eyemakeup.jpg" alt="" />
                    <a class="btn hvr-hover" style="background-color: #fcf0cc;" href="#">EYE MAKEUP</a>
                </div>
            </div>           
        </div>

        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="shop-cat-box">
                    <img class="img-fluid" src="img/2f_sku_187164_1000x1000_0.png" alt="" />
                    <a class="btn hvr-hover" style="background-color: #fcf0cc;" href="#">LIP MAKEUP</a>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="shop-cat-box">
                    <img class="img-fluid" src="img/2642-Types-Of-Lip-Makeup.png" alt="" />
                    <a class="btn hvr-hover" style="background-color: #fcf0cc;" href="#">GIFT SET</a>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- End Categories -->

    <div class="container">        
        <div class="row">
            <div class="col-lg-12">
                <div class="mid-menu text-center">
                    <div class="button-group m-button-group">
                        <a href="#"><button class="best-seller">Best Seller</button></a>
                        <a href="#"><button class="new arrivals">New arrivals</button></a>
                        <a href="#"><button class="items sale">Items Sale</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- Section -->
<div class="products-box">
        <div class="container">
            <div class="row special-list">
                <?php 
                     require_once("connect.php");
                    $query="SELECT * FROM tblitem";
                    $ret=mysqli_query($conn,$query);
                    $num_results=mysqli_num_rows($ret);
                    $row=mysqli_fetch_array($ret);

                    for($row=0;$row<$num_results;$row+=2) {
                        $query2="SELECT * FROM tblitem
                            ORDER BY itemid DESC LIMIT $row,2";
                        $ret2=mysqli_query($conn,$query2);
                        $num_results2=mysqli_num_rows($ret2);


                     for ($i=0; $i <$num_results2 ; $i++){

                        $row2=mysqli_fetch_array($ret2);
                            $img=$row2["image"];
                        ?>
                <div class="col-lg-3 col-md-6 special-grid top-featured">
                    <div class="products-single fix">
                        <div class="box-img-hover">
                            <div class="type-lb">
                                <p class="new">New</p>
                            </div>
                            <img src="<?php echo $img ?>" class="img-fluid" alt="Image">
                            <div class="mask-icon">
                                <ul>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="View"><i class="fas fa-eye"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Compare"><i class="fas fa-sync-alt"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Add to Wishlist"><i class="far fa-heart"></i></a></li>
                                </ul>
                                <a class="cart" href="#">Add to Cart</a>
                            </div>
                        </div>
                        <div class="why-text">
                            <p><?php  echo $row2["itemname"] ?></p>
                            <h4>Volumizing eyebrow mascara</h4>
                            <h5><del>$48.00</del>$<?php  echo $row2["price"] ?></h5>
                        </div>
                    </div>
                </div>

                <!-- <div class="col-lg-3 col-md-6 special-grid top-featured">
                    <div class="products-single fix">
                        <div class="box-img-hover">
                            <div class="type-lb">
                                <p class="sale">Sale</p>
                            </div>
                            <img src="img/Eye-reviving-dark-circle-concealer-beige-chair.jpg" class="img-fluid" alt="Image">
                            <div class="mask-icon">
                                <ul>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="View"><i class="fas fa-eye"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Compare"><i class="fas fa-sync-alt"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Add to Wishlist"><i class="far fa-heart"></i></a></li>
                                </ul>
                                <a class="cart" href="#">Add to Cart</a>
                            </div>
                        </div>
                        <div class="why-text">
                            <p>Face,Lips,Skin</p>
                            <h4>Eye-reviving dark circle concealer – beige chair</h4>
                            <h5><del>$66.00</del> $33.00</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 special-grid best-seller">
                    <div class="products-single fix">
                        <div class="box-img-hover">
                            <div class="type-lb">
                                <p class="sale">Sale</p>
                            </div>
                            <img src="img/Waterproof-eyeliner-.jpg" class="img-fluid" alt="Image">
                            <div class="mask-icon">
                                <ul>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="View"><i class="fas fa-eye"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Compare"><i class="fas fa-sync-alt"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Add to Wishlist"><i class="far fa-heart"></i></a></li>
                                </ul>
                                <a class="cart" href="#">Add to Cart</a>
                            </div>
                        </div>
                        <div class="why-text">
                            <p>Eye,Face</p>
                            <h4>Waterproof eyeliner</h4>
                            <h5><del>$39.00</del> $33.00</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 special-grid best-seller">
                    <div class="products-single fix">
                        <div class="box-img-hover">
                            <div class="type-lb">
                                <p class="sale">Sale</p>
                            </div>
                            <img src="img/Eye-reviving-dark-circle-concealer-beige-chair (3).jpg" class="img-fluid" alt="Image">
                            <div class="mask-icon">
                                <ul>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="View"><i class="fas fa-eye"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Compare"><i class="fas fa-sync-alt"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Add to Wishlist"><i class="far fa-heart"></i></a></li>
                                </ul>
                                <a class="cart" href="#">Add to Cart</a>
                            </div>
                        </div>
                        <div class="why-text">
                            <p>Eye,Skin</p>
                            <h4>Long-wear cream eyeliner – noir</h4>
                            <h5><del>$28.00</del> $22.00</h5>
                        </div>
                    </div>
                </div> -->
            <?php   
                    }
                }
                 ?>                
            </div>
            <!-- <div class="row special-list">
                <div class="col-lg-3 col-md-6 special-grid top-featured">
                    <div class="products-single fix">
                        <div class="box-img-hover">
                            <div class="type-lb">
                                <p class="new">New</p>
                            </div>
                            <img src="img/Waterproof-vinyl-eyeliner-prune-1-400x400 (1).jpg" class="img-fluid" alt="Image">
                            <div class="mask-icon">
                                <ul>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="View"><i class="fas fa-eye"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Compare"><i class="fas fa-sync-alt"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Add to Wishlist"><i class="far fa-heart"></i></a></li>
                                </ul>
                                <a class="cart" href="#">Add to Cart</a>
                            </div>
                        </div>
                        <div class="why-text">
                            <p>Brushes,Eyes,Face</p>
                            <h4>Waterproof vinyl eyeliner – prune</h4>
                            <h5>$43.00</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 special-grid top-featured">
                    <div class="products-single fix">
                        <div class="box-img-hover">
                            <div class="type-lb">
                                <p class="sale">Sale</p>
                            </div>
                            <img src="img/Perfect-gaze-dark-circle-concealer-biscuit-2.jpg" class="img-fluid" alt="Image">
                            <div class="mask-icon">
                                <ul>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="View"><i class="fas fa-eye"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Compare"><i class="fas fa-sync-alt"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Add to Wishlist"><i class="far fa-heart"></i></a></li>
                                </ul>
                                <a class="cart" href="#">Add to Cart</a>
                            </div>
                        </div>
                        <div class="why-text">
                            <p>Face,Lips</p>
                            <h4>L’oreal Tendertalk Lip Balm</h4>
                            <h5><del>$66.00</del> $22.00</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 special-grid best-seller">
                    <div class="products-single fix">
                        <div class="box-img-hover">
                            <div class="type-lb">
                                <p class="sale">Sale</p>
                            </div>
                            <img src="img/Eye-reviving-dark-circle-concealer-beige-chair (2).jpg" class="img-fluid" alt="Image">
                            <div class="mask-icon">
                                <ul>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="View"><i class="fas fa-eye"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Compare"><i class="fas fa-sync-alt"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Add to Wishlist"><i class="far fa-heart"></i></a></li>
                                </ul>
                                <a class="cart" href="#">Add to Cart</a>
                            </div>
                        </div>
                        <div class="why-text">
                            <p>EYES,FACE</p>
                            <h4>Sephora Cream Color Base</h4>
                            <h5> $39.00</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 special-grid best-seller">
                    <div class="products-single fix">
                        <div class="box-img-hover">
                            <div class="type-lb">
                                <p class="sale">Sale</p>
                            </div>
                            <img src="img/Fluid-foundation.jpg" class="img-fluid" alt="Image">
                            <div class="mask-icon">
                                <ul>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="View"><i class="fas fa-eye"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Compare"><i class="fas fa-sync-alt"></i></a></li>
                                    <li><a href="#" data-toggle="tooltip" data-placement="right" title="Add to Wishlist"><i class="far fa-heart"></i></a></li>
                                </ul>
                                <a class="cart" href="#">Add to Cart</a>
                            </div>
                        </div>
                        <div class="why-text">
                            <p>Face,Lips,Skin</p>
                            <h4>Mineralize Charged Water Charcoal Spray</h4>
                            <h5>$98.00</h5>
                        </div>
                    </div>
                </div>                
            </div> -->
        </div>
    </div>
<!-- /////pagination////// -->
    <div div="row">
        <ul class="pagination pagination-lg justify-content-end">
            <li class="page-item active">
                <a class="page-link active rounded-0 mr-3 shadow-sm border-top-0 border-left-0" href="#" tabindex="-1">1</a>
            </li>
            <li class="page-item">
                <a class="page-link rounded-0 mr-3 shadow-sm border-top-0 border-left-0 text-dark" href="#">2</a>
            </li>
            <li class="page-item">
                <a class="page-link rounded-0 shadow-sm border-top-0 border-left-0 text-dark" href="#">3</a>
            </li>
        </ul>
    </div>
<!-- //////pagination end///// -->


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