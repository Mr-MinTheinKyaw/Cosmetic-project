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
                                    <a class="nav-link" href="itemreg.php">Item-REG</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="customerlogout.php">Logout</a>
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
                        <!-- <a class="nav-icon position-relative text-decoration-none" href="#">
                            <i class="fa fa-fw fa-user fa-2x text-light mr-3"></i>
                            <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark">+99</span>
                        </a> -->
                        <a class="nav-icon position-relative text-decoration-none" href="#">
                            <img class="img-profile rounded-circle" style="width: 29px;" 
                                    src="UpImg/undraw_profile.svg">
                        </a>
                        <h4 class="card-title" style="color: white;"><?php echo htmlspecialchars($_SESSION['aname']); ?></h4>
                    </div>
            </div>
		</div>
	</nav>
   
	<!-- End Header -->