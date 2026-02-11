<?php
	header("Content-Type: application/json");
	include('db_config.php');
	$result = mysqli_query($conn, "SELECT sector as label, amount as value FROM chart_budget");
	$data = [];

	while($row = mysqli_fetch_assoc($result)) { $data[] = $row; }
		echo json_encode($data);
		mysqli_close($conn);
?>