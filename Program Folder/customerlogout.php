<?php 
    session_start();
    session_destroy();

    $_SESSION['CustomerID']=null;
    $_SESSION['aname']=null;
    // header("location:Customer_Logout.php");
    echo'<script type="text/javascript">
                alert("Logout successful");
                window.location.href="index.php";</script>';
    

?>