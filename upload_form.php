<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>document</title>
</head>
<body>
    <form action="upload.php" method="post" enctype="multipart/form-data">
        <label>Select image to upload: </label><br>
        <input type="file" name="image" accept="image/*"><br><br>
        <input type="submit" value="Upload Image">
    </form>
</body>
</html>