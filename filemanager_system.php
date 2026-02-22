<?php
$filename = "sample.txt";
// fopen() + fwrite() 
// open file in write mode
$file = fopen($filename, "w");   
fwrite($file, "Hello Meghana\n");
fwrite($file, "Learning PHP File Handling\n");
fclose($file);  
echo "File written successfully!<br><br>";

//fread() 
$file = fopen($filename, "r");
$content = fread($file, filesize($filename));
echo "Using fread():<br>";
echo nl2br($content);
fclose($file);
echo "<br><br>";

// file_get_contents() 
echo "Using file_get_contents():<br>";
echo nl2br(file_get_contents($filename));
echo "<br><br>";

// file_put_contents() 
file_put_contents($filename, "New Content Added\n", FILE_APPEND);
echo "New content appended.<br><br>";

// file() 
echo "Using file() function:<br>";
$lines = file($filename);
foreach($lines as $line){
    echo $line . "<br>";
}
if(file_exists($filename)) {
    echo "File Exists<br>";
    echo "Size: " . filesize($filename) . " bytes<br>";
    echo "Type: " . filetype($filename) . "<br>";
    echo "Last Access: " . date("d-m-Y H:i:s", fileatime($filename)) . "<br>";
    echo "Last Modified: " . date("d-m-Y H:i:s", filemtime($filename)) . "<br>";
    echo "Created Time: " . date("d-m-Y H:i:s", filectime($filename)) . "<br>";
    echo "Permissions: " . substr(sprintf('%o', fileperms($filename)), -4) . "<br>";
    echo "Owner: " . fileowner($filename) . "<br>";
    echo "Group: " . filegroup($filename) . "<br>";
    echo "Inode: " . fileinode($filename) . "<br>";
}
// mkdir()
mkdir("testfolder");
echo "Folder created<br>";
// copy()
copy("sample.txt", "copy_sample.txt");
echo "File copied<br>";
// rename()
rename("copy_sample.txt", "renamed_sample.txt");
echo "File renamed<br>";
// is_file() & is_dir()
if(is_file("sample.txt")){
    echo "sample.txt is a file<br>";
}
if(is_dir("testfolder")){
    echo "testfolder is a directory<br>";
}
// unlink()
unlink("renamed_sample.txt");
echo "File deleted<br>";
// rmdir()
rmdir("testfolder");
echo "Folder removed<br>";
//getcwd()
echo "Current Directory: " . getcwd() . "<br><br>";
// scandir()
$files = scandir(".");
echo "Using scandir():<br>";
foreach($files as $file){
    echo $file . "<br>";
}
echo "<br>Using opendir() and readdir():<br>";

$dir = opendir(".");
while(($file = readdir($dir)) !== false){
    echo $file . "<br>";
}
closedir($dir);

// chdir()
chdir("..");
echo "<br>Changed Directory to: " . getcwd();

$file = fopen("lockfile.txt", "w");

if(flock($file, LOCK_EX)) {   // exclusive lock
    fwrite($file, "This file is locked while writing\n");
    flock($file, LOCK_UN);    // unlock
    echo "File written with locking";
} else {
    echo "Could not lock file";
}

fclose($file);

?>