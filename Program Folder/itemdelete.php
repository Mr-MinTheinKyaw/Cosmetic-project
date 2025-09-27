<?php 
	include_once("connect.php");

	$iditem=$_GET['iditem'];

	$sql="DELETE 
		FROM tblitem
		WHERE itemid='$iditem'";
		$qry=mysqli_query($conn,$sql);

		if ($qry) {
			echo "<script>window.alert('DELETE');
					window.location.href='itemreg.php';
				</script>";
		}
 ?>