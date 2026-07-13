<?php
	$conn = mysqli_connect("localhost", "root", "product");
	$title = $_POST['title'];
	$price = $_POST['price'];

	$ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
	$randomName =uniqid(). '.' . $ext;
	$target_file = "pic/" . $randomName;
	move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);

	$sql = "insert into products(title,pic,price)values('$title','$randomName','$price')";
	mysqli_query($conn, $sql);

	header("location: show.php")
?>