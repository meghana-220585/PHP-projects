<!DOCTYPE html>
<html>
<head>
    <title>File Upload System</title>
</head>
<body>

<h2>Upload a File</h2>

<form action="upload.php" method="POST" enctype="multipart/form-data">
    Select File:
    <input type="file" name="myfile" required>
    <br><br>
    <input type="submit" value="Upload">
</form>

</body>
</html>