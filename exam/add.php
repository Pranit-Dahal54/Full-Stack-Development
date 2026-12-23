<?php
require "index.php"

$sql = "INSERT INTO exam_snacks(snackName, price) VALUES(?,?)";

$stmt= $conn->prepare($sql){

	$stmt-> bind_param($snackName,$price);

	$stmt->execute();	
}
?>
