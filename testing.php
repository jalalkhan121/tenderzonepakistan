<?php 
//phpinfo();

//exit(0);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

echo "Works fine...";  

$servername = '93.190.143.108';
$username = 'tenderzo_user';
$password = '}ttN(yJE=o_]';
$dbname = 'tenderzo_pakistan_db';

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
// Check connection
if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
} else {
    
    echo "Double check it...";
}

?>
