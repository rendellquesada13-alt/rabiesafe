<?php

	$servername = 'localhost';
	$user 		= 'root';
	$pass 		= '';
	$db 		= 'rabies_db';
	$conn 		= mysqli_connect($servername, $user, $pass, $db);
	
	if(!$conn){
		die("DB Connection Failed: " . mysqli_connect_error()).'<br>';
	}
?>