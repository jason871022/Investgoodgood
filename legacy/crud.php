<?php
	$name=$_POST['name'];
	$account=$_POST['account'];
	$pw=$_POST['password'];
	$conn = mysqli_connect("localhost","root","root","members");
	switch ($_GET['act']) {
		case "1":$sql="insert into account(name,account,password) values('$name','$account','$pw')";break;
		case "2":$sql="update account set name='Eric' where id='1'";break;
		case "3":$sql="delete from account where id='10'";break;
	}
	mysqli_query($conn, $sql);
	
?>