<?php
	$conn = mysqli_connect("localhost", "root", "root", "members");
	$key = $_GET['keyword'];
	$sql = "select * from product where description like '%$key%'";
	$result = mysqli_query($conn, $sql);
	while($row=mysqli_fetch_array($result)){
		echo $row['id'];
		echo "<img src='pic/" . $row['pic'] . "'>";
		echo $row['price'];
	}
?>
<img src='pic/'>