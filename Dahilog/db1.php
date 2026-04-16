<?php 
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'simple_login';

$conn = mysql_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysql_connect_error());
}
?>