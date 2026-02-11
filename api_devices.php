<?php
	header("Content-Type: application/json");
	include('db_config.php');
	$result = mysqli_query($conn, "SELECT device as label, share as value FROM chart_devices");
	$data = [];

	while($row = mysqli_fetch_assoc($result)) { $data[] = $row; }
		echo json_encode($data);
		mysqli_close($conn);
?>