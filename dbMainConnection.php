<?php 
function database_connection(){	
	$host = "localhost";
	$username = "root";
	$password = "";
	$database = "neelam_new";

	$neelam = mysqli_connect($host, $username, $password, $database);
	return $neelam;
}
?>