<?php
$host="localhost";
$dbname="db_projet";
$username="root";
$password="";

try{
$connexion=new PDO("mysql:host=$host;dbname=$dbname;charset=utf8",$username,$password,
	[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
	PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
													
}catch(PDOException $e) {

die("Database connection failed.");

}

?>