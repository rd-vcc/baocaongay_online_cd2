<?php 
	$servername = "103.138.88.37";
	$username = "vcc81066_db";
	$password = "R26r_c^tM7VgY_n^";
	$dbname = "vcc81066_db";
	$port = "3306";

	$conn =  new mysqli($servername, $username, $password, $dbname, $port);
	$conn->set_charset("utf8");
	if ($conn->connect_error) {
	    die("Connection failed: " . $conn->connect_error);
	}
?>