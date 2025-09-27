<?php 
	function autoid($tableName,$fieldName,$prefix,$noOfLeadingZeros)
	{
		$conn = mysqli_connect("localhost", "root", "", "beautydiary");

		$newID="";
		$sql="";
		$value=1;

		$sql="SELECT  $fieldName   FROM  $tableName  ORDER BY $fieldName DESC";

		$result=mysqli_query($conn,$sql);
		$noOFRow=mysqli_num_rows($result);
		$row=mysqli_fetch_array($result);

		if($noOFRow<1)
		{
			return $prefix . "00001";
		}
		else
		{
			$oldID=$row[$fieldName];
			$oldID=str_replace($prefix, "",$oldID);
			$value=(int)$oldID;
			$value++;
			$newID=$prefix . NumberFormatter($value,$noOfLeadingZeros);
			return $newID;
		}
	}

	function NumberFormatter($number,$n)
	{
		return str_pad((int) $number,$n,"0",STR_PAD_LEFT);
	}

 ?>