<?php
$conn = mysqli_connect('localhost', 'root', '', 'winner');

if (!$conn) {
		echo "Error" . mysqli_connect_error();
		}
?>