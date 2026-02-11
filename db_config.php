<?php
	define("DB_HOST", "host");
	define("DB_USER", "user");
	define("DB_PASS", "pass"); 
	define("DB_NAME", "name");

	$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
		if (!$conn) {
    		die("Connection failed: " . mysqli_connect_error());
}
?>