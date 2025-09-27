<?php 
		function Insert($itemid,$NoOfQty)
		{
			$conn = mysqli_connect("localhost", "root", "", "beautydiary");
			$sql="SELECT * FROM tblitem where itemid='$itemid'";
			$query=mysqli_query($conn,$sql);

			if (mysqli_num_rows($query)<1) 
			{
				return false;
			}

			$row=mysqli_fetch_array($query);

			$itemid=$row['itemid'];
			$itemname=$row['itemname'];
			$price=$row['price'];
			$qty=$row['qty'];
			$image=$row['image'];
			$description=$row['description'];

			if (isset($_SESSION['reservation'])) 
			{
				$index=IndexOf($itemid);

				if ($index==-1)
				{
					$size=count($_SESSION['reservation']);

					$_SESSION['reservation'][$size]['itemid']=$itemid;
					$_SESSION['reservation'][$size]['itemname']=$itemname;
					$_SESSION['reservation'][$size]['qty']=$qty;
					$_SESSION['reservation'][$size]['price']=$price;
					$_SESSION['reservation'][$size]['NoOfQty']=$NoOfQty;
					$_SESSION['reservation'][$size]['image']=$image;
				}
			


			else
				{
					$_SESSION['reservation'][$index]['itemid']=$itemid;
					$_SESSION['reservation'][$index]['itemname']=$itemname;
					$_SESSION['reservation'][$index]['qty']=$qty;
					$_SESSION['reservation'][$index]['price']=$price;
					$_SESSION['reservation'][$index]['NoOfQty']=$_SESSION['reservation'][$index]['NoOfQty']+$NoOfQty;
					$_SESSION['reservation'][$index]['image']=$image;
				}

			}

		else
		{
				$_SESSION['reservation']=array();

				$_SESSION['reservation'][0]['itemid']=$itemid;
					$_SESSION['reservation'][0]['itemname']=$itemname;
					$_SESSION['reservation'][0]['qty']=$qty;
					$_SESSION['reservation'][0]['price']=$price;
					$_SESSION['reservation'][0]['NoOfQty']=$NoOfQty;
					$_SESSION['reservation'][0]['image']=$image;

		}
	}

	function Remove($itemid)
		{
			$index=IndexOf($itemid);

			if($index>-1)
			{
				unset($_SESSION['reservation'][$index]);
			}

			$_SESSION['reservation']=array_values($_SESSION['reservation']);
		}

	function Clear()
		{
			unset($_SESSION['reservation']);
		}

	function IndexOf($itemid)
	{
		if(!isset($_SESSION['reservation']))
			return-1;

		$size=count($_SESSION['reservation']);

		if($size==0)
			return-1;

		for($i=0;$i<$size;$i++)
		{
			if($itemid==$_SESSION['reservation'][$i]['itemid'])
			{
				return $i;
			}
		}

	return-1;

	}

	function Get_TotalAmount()
	{
		if(!isset($_SESSION['reservation']))
		{
			return 0;
		}

		$total=0;
		$size=count($_SESSION['reservation']);

		for ($i=0; $i <$size ; $i++)
		{ 
			$qty=$_SESSION['reservation'][$i]['NoOfQty'];
			$price=$_SESSION['reservation'][$i]['price'];

			$total=$total+($qty*$price);
		}

		return $total;
	}
 ?>