<?php 
    session_start();

    include_once('inc/header.php');
?>



 <!-- Contact Page -->
     <section class="contact-page-section">
      <div class="container">
            <div class="inner-container">        
          <!--Form Column-->
            <div class="form-column col-md-12 col-sm-12 col-xs-12">
              <div class="inner-column">
                  
                    <!--Contact Form-->
                    <div class="contact-form">
        <h2>Item_Display</h2>
            
    <form action="#" method="POST">
        <?php 
            require_once("connect.php");
            $query="SELECT * FROM tblitem";
            $ret=mysqli_query($conn,$query);
            $num_results=mysqli_num_rows($ret);


            echo "<table width=\"100%\" border=\"3\">";
            echo "<th align=\"left\">itemid</th>";

            echo "<th align=\"left\">ItemName</th>";

            echo "<th align=\"left\">Price</th>";

            echo "<th align=\"left\">Qty</th>";

            echo "<th align=\"left\">image</th>";

            echo "<th align=\"left\"></th>";

            echo"</tr>";

            for ($i=0; $i <$num_results ; $i++) { 
                $row=mysqli_fetch_array($ret);
                $img=$row["image"];

                echo "<tr>";
                echo "<td>" .$row["itemid"] ."</td>";
                echo "<td>" .$row["itemname"] ."</td>";
                echo "<td>" .$row["price"] ."</td>";
                echo "<td>" .$row["qty"] ."</td>";
                echo "<td>" ."<img width=\"100\"height=\"100\" src=\"".$img."\"alt=\"\"/>"."</td>";
                echo "<td>" ."<a href=\"itemdetail.php?iditem=".$row["itemid"] ."\">Details>></a>" ."</td>";
                echo "</tr>";
            }

            echo "</table>";
         ?>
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