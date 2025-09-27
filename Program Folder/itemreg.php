<?php 
	session_start();
	include_once("connect.php");

	if (isset($_POST['btnsave'])) {
		// code...
		$itemname=$_POST['txtname'];
		$price=$_POST['txtprice'];
		$qty=$_POST['txtqty'];
		// $img=$_POST['txtimg'];
		$desc=$_POST['textdesc'];

		$image=$_FILES['txtimg']['name'];
		//image storing folder,indicate right path
		$folder="UpImg/";

		//img checking if exist or input filed is not empty
		if ($image) {
			//filename create
			$filename=$folder .$itemname. "_" .$image;

			//uploading image to specified folder
			$copied=copy($_FILES['txtimg']['tmp_name'],$filename);

			//checking if upload successfull
			if (!$copied) {
				exit("Problem occured. Cannot Upload Prodcut Image.");
				// code...
			}
			// code...
		}

		$sql_check="SELECT * FROM tblitem
			WHERE itemname='$itemname'
			";
			$qry_check=mysqli_query($conn,$sql_check);
			$count_check=mysqli_num_rows($qry_check);

			if ($count_check > 0) {
				echo "Item Name Already Exist;
				</script>";// code...
			}

			else {
				
				 $sql="INSERT INTO tblitem (itemname,price,qty,image,description) VALUES ('$itemname', '$price','$qty','$filename','$desc')";  
				$qry=mysqli_query($conn,$sql);

			if ($qry) {
				echo "<script>window.alert('success');</script>";// code...
					}
				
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
                                    
            						<a class="nav-link" href="admin_home.php">ADMIN HOME</a>
            					</li>
            					<li class="nav-item">
            						<a class="nav-link" href="adminreg.php">Admin-REG</a>
            					</li>
                                <li class="nav-item">
                                    <a class="nav-link" href="itemreg.php">ITEM-REG</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="itemdisplay.php">ITEM-Display</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="Admin/Admin_logout.php">Logout</a>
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
                            <!-- <span class="position-absolute top-0 left-100 translate-middle badge rounded-pill bg-light text-dark">+99</span> -->
                        </a>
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
	
<section class="contact-page-section">
      <div class="container">
            <div class="inner-container">
              <div class="row clearfix">
              	<!--Form Column-->
                    <div class="form-column col-md-3 col-sm-12 col-xs-12">
                      <div class="inner-column">

                      	<!--Contact Form-->
	                        <div class="contact-form">
	                            <form method="post" action="#" id="contact-form" enctype="multipart/form-data">
	                      	
								<h1>Item REG</h1>

								Item Name:
								<input type="text" name="txtname" placeholder="Enter Item Name" autofocus required><br>

								Item Price:
								<input type="number" name="txtprice" placeholder="Enter Item Price" required><br>

								Item Qty:
								<input type="number" name="txtqty" placeholder="Enter Item Qty" required><br>

								Item Image:
								<input type="file" name="txtimg" placeholder="" autofocus required><br>

								Item Description:
								<textarea name="textdesc"></textarea>
								<br>

								<input type="submit" name="btnsave" value="Save">

								<input type="reset" name="btncanel" value="Cancel">
								</form>
							</div>
						</div>
				  	</div>
				

					<div class="info-column col-md-9 col-sm-12 col-xs-12">
					   <div class="inner-column">
						<div class="container">
						  <!-- <h2>ITEM List</h2> -->
						  <div class="table-responsive"> 
						  	<table class="table table-hover table-danger table-bordered">
								<tr>
									<th>ITEM ID</th>
									<th>ITEM Name</th>
									<th>Price</th>
									<th>Qty</th>
									<th>Image</th>
									<th>Update</th>
									<th>Delete</th>

								</tr>

									
										<?php 
											$sql_select="SELECT * FROM tblitem";
											$qry_select=mysqli_query($conn,$sql_select);
											
											$count=mysqli_num_rows($qry_select);
											for ($i=0; $i < $count; $i++) { 
												$row=mysqli_fetch_array($qry_select);
												// code...
										?>
									<tr>		
										<td><?php echo $row['itemid'] ?></td>
										<td><?php echo $row['itemname'] ?></td>
										<td><?php echo $row['price'] ?></td>
										<td><?php echo $row['qty'] ?></td>
										<td><img src="<?php echo $row['image'] ?>"width="50"></td>

										<td>
							 			<a href="itemupdate.php?iditem=<?php echo $row['itemid'] ?>">Edit</a>
							 			</td>

							 			<td>
							 			<a href="itemdelete.php?iditem=<?php echo $row['itemid'] ?>">Delete</a>
							 			</td>
									</tr>
										<?php
											}
										?>
										
								</table>
							
							</div>
						</div>
						</div>
					</div>
			 </div>
			</div>
		</div>
</section>
</body>
</html>