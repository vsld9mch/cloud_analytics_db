<?php
	header("Content-Type: application/json");
	include('db_config.php');
	$result = mysqli_query($conn, "SELECT lang as label, users as value FROM chart_langs");
	$data = [];
	
	while($row = mysqli_fetch_assoc($result)) { $data[] = $row; }
		echo json_encode($data);
		mysqli_close($conn);
?>