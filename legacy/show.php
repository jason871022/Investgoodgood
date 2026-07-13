<h3>Product list</h3>
<?php
	$conn = mysqli_connect("localhost", "root", "root", "product");
	$sql = "select * from products";
	$result = mysql_query($conn, $sql);
	while ($row = mysqli_fetch_query($result)) {
		echo $row['title'];
		echo "<img src= 'pic/" . $row['pic']. "'>";
	}
?>