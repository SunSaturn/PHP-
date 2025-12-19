<?php 
	$path = "";
	$file = $path."file.txt";

	$rus = $_POST['rus'];
	$math = $_POST['math'];
	$inf = $_POST['inf'];
	$rus_at = $_POST['rus_at'];
	$math_at = $_POST['math_at'];
	$inf_at = $_POST['inf_at'];
	
	$line = $_POST['from1'];

	$line = "\n".$line;
	$line .= ",".$rus.",".$math.",".$inf.",".$rus_at.",".$math_at.",".$inf_at.";";


	if (strlen(file_get_contents($file)) == 0){
	file_put_contents($file, 'FIO, BIRTH, SCHOOL, OBSHAGA, RUS_EXAM, MATH_EXAM, INF_EXAM, RUS_AT, MATH_AT, Inf_AT;');
	}
	file_put_contents($file, $line, FILE_APPEND);

	header("Location: done.html");
?>
