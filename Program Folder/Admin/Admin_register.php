<?php 
    session_start();
    include_once("connect.php");

    if (isset($_POST['btnregister'])) {
        // code...
         $adminname=$_POST['txtadminname'];
         $ph=$_POST['txtph'];
         $email=$_POST['txtemail'];
         $password=$_POST['txtpassword'];

        $sql_check="SELECT * FROM tbladmin
            WHERE Email='$email'
            AND Phone='$ph'
            ";
            $qry_check=mysqli_query($conn,$sql_check);
            $count_check=mysqli_num_rows($qry_check);

            if ($count_check > 0) {
                echo "Admin Email already Exist!";// code...
            }

            else {
                $sql="INSERT INTO tbladmin (Name,Phone,Email,Password) VALUES ('$adminname', '$ph','$email','$password')";
        $qry=mysqli_query($conn,$sql);

        if ($qry) {
            echo "<script>window.alert('Customer register successful');
                    window.location.href='Admin_login.php';
                </script>";
        }
            }
        
    }
    
    
 ?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Admin - Register</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-5 d-none d-lg-block bg-register-image"></div>
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
                            </div>
                            <form class="user" method="POST" action="#">
                                <div class="form-group row">
                                    <div class="col-sm-12 mb-6 mb-sm-0">
                                        <input type="text" name="txtadminname" class="form-control form-control-user" id="exampleFirstName"
                                            placeholder="Your Name">
                                    </div>
                                    <!-- <div class="col-sm-6">
                                        <input type="text" class="form-control form-control-user" id="exampleLastName"
                                            placeholder="Last Name">
                                    </div> -->
                                </div>
                                <div class="form-group">
                                    <input type="email" name="txtemail" class="form-control form-control-user" id="exampleInputEmail"
                                        placeholder="Email Address">
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="password" name="txtpassword" class="form-control form-control-user"
                                            id="exampleInputPassword" placeholder="Password">
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="text" name="txtph" class="form-control form-control-user"
                                            id="exampleRepeatPassword" placeholder="Enter your phone">
                                    </div>
                                </div>
                                <div class="form-group col-md-12 col-sm-12 co-xs-12">

                                    <button type="submit" name="btnregister" class="btn btn-primary btn-user btn-block">Register Account</button>
                                </div>
                                
                                <hr>
                                <a href="index.html" class="btn btn-google btn-user btn-block">
                                    <i class="fab fa-google fa-fw"></i> Register with Google
                                </a>
                                <a href="index.html" class="btn btn-facebook btn-user btn-block">
                                    <i class="fab fa-facebook-f fa-fw"></i> Register with Facebook
                                </a>
                            </form>
                            <hr>
                            <div class="text-center">
                                <a class="small" href="forgot-password.html">Forgot Password?</a>
                            </div>
                            <div class="text-center">
                                <a class="small" href="Admin_login.php">Already have an account? Login!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

</body>

</html>