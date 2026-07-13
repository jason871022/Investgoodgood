<?php
	$conn = mysqli_connect("localhost", "root", "root","members");
	//$sql = "insert into account (name)values('Erine')";
	//$sql = "update account set name ='Eric' where id = '1'";
	$sql ="delete from account where id ='1' ";
	mysqli_query($conn, $sql);
?>