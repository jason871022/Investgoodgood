<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<?php
		$conn = mysql_connect("localhost", "root", "root",  "ncku_db");
		$sql = "insert into students(roll_id, name, class, major)
				values('NCKU-125','Felix','3', 'CS')";
		mysqli_query($conn, $sql);
	?>
</body>
</html>
<body>

</body>
<