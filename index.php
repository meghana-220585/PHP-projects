<!DOCTYPE html>
<html>
<head>
    <title>file manager</title>
</head>
<body>
    <h2>File Manager</h2>
    <form method="POST" encrypt="multipart/form-data">
        <input type="file" name="myfile" required>
        <button type="submit" name="upload">Upload</button>
    </form>
    <hr>
    <h3>upload files</h3>
    <tr>
        <th>Filename</th>
        <th>Filesize(kb)</th>
        <th>Last modified</th>
        <th>Dowload</th>
        <th>Delete</th>
    </tr>
</body>
</html>