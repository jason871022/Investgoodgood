<?php
	ob_start();
	if($_COOKIE['id']!=""){
		echo " Hi, ", $_COOKIE['id'];
	}else{
		header("location: form.php");
	}
?>