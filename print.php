<?php 
$file = file_get_contents("file.txt");
$file_array = explode(';', $file);

$head = array("ФИО",
          "Дата рождения",
          "Год окончания школы",
          "Нуждается ли в общежитии",
          "Русский язык",
          "Математика",
          "Информатика",
          "Русский язык",
          "Математика",
          "Информатика");



$lines =  array();
for ($i = 1; $i < count($file_array); $i++){
  $line = explode(',', $file_array[$i]);
  for($j = 0; $j < count($line); $j++){
    if ((int)$line[$j] == 1) $line[$j] = "Да";
    if ($line[$j] == '0') $line[$j] = "Не явился";
    if ((int)$line[$j] == -3) $line[$j] = "Зачет";
    if ((int)$line[$j] == -2) $line[$j] = "Прослушан курс"; 
    if ((int)$line[$j] == -10) $line[$j] = "Нет";
  }
  array_push($lines, $line);
}
?>

<html>
<head>
<title>Все абитуриенты</title>
<style>
table {width: 100%; border-collapse: separate; border-spacing: 4px; text-align: center;}
table thead tr {color: #ffffff; font-weight: bold;}
table thead tr td {border-radius: 4px 4px 0 0; background: #ffd899;}
table tbody tr td {border: 1px solid #ffd899; border-radius: 4px; background: #ffefd5;}
table tbody tr td:hover {background: #ffd899; transition-duration: 0.1s;}
</style>
</head>

<body>
	<center><h2>Абитуриенты</h2></center>
    <table>
      <tr>
          <td colspan="4"><b>Общая информация</b></td>
          <td colspan="3"><b>Оценки за экзамены</b></td>
          <td colspan="3"><b>Оценки в аттестате</b></td>
      </tr>
      <tr>
      <?php for ($i = 0; $i < count($head); $i++) {
          echo "<td><b>".$head[$i]."</b></td>";
      } ?>
      </tr>
      <?php for ($i = 0; $i < count($lines) - 1; $i++) {
          for ($j = 0; $j < count($lines[$i]); $j++){
            echo "<td>".$lines[$i][$j]."</td>";
          }
          echo "</tr>";
      } ?>

    </table>
    <br>
<center><h3>Не явился = 0; прослушан курс = 2; зачет = 3.<h3></center>
    <div align="center">
    	<a href="index.php">Вернуться на главную</a>
    </div>

</body>
</html>
