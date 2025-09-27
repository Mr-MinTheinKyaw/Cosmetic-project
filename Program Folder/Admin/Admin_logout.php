<?php 
    session_start();
    session_destroy();

    $_SESSION['aid']=null;
    $_SESSION['aname']=null;
    // header("location:Customer_Logout.php");
    echo'<script type="text/javascript">
                alert("Logout successful");
                window.location.href="Admin_login.php";</script>';
    

?>