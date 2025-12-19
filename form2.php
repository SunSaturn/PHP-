<?php 
$FIO = $_POST['FIO'];
$birth = $_POST['birth'];
$school = $_POST['school'];
if (!empty($_POST['obshaga'])) $obshaga = 1;
else $obshaga = -10;

$from1 = $FIO.",".$birth.",".$school.",".$obshaga;

?>
<html>
<head>
<title>Форма 2. Данные об оценках.</title>
</head>
<body>
<form align="center" action="add.php" method="POST">
<h3>Оценки в аттестате</h3>
           Русский язык
           <select class="selector" name="rus_at">
                <option value="5">5</option>
                <option value="4">4</option>
                <option value="3">3</option>
                <option value="2">2</option>
                <option value="-3">Зачет</option>
                <option value="-2">Прослушан курс</option>
            </select>
            <br>
            Математика
            <select class="selector" name="math_at">
                <option value="5">5</option>
                <option value="4">4</option>
                <option value="3">3</option>
                <option value="2">2</option>
                <option value="-3">Зачет</option>
                <option value="-2">Прослушан курс</option>
            </select>
            <br>
            Информатика
            <select class="selector" name="inf_at">
                <option value="5">5</option>
                <option value="4">4</option>
                <option value="3">3</option>
                <option value="2">2</option>
                <option value="-3">Зачет</option>
                <option value="-2">Прослушан курс</option>
            </select>
<h3>Оценки вступительных экзаменов</h3>
           Русский язык
           <select class="selector" name="rus">
                <option value="5">5</option>
                <option value="4">4</option>
                <option value="3">3</option>
                <option value="2">2</option>
                <option value="0">Не явился</option>
           </select>
           <br>
           Математика
           <select class="selector" name="math">
                <option value="5">5</option>
                <option value="4">4</option>
                <option value="3">3</option>
                <option value="2">2</option>
                <option value="0">Не явился</option>
           </select>
           <br>
           Информатика
           <select class="selector" name="inf">
                <option value="5">5</option>
                <option value="4">4</option>
                <option value="3">3</option>
                <option value="2">2</option>
                <option value="0">Не явился</option>
           </select>
          <br>
          <input type="hidden" name="from1" value="<?=$from1?>">
          <div align="center" style="margin-top: 25px;">
            <input type="submit" name="" value="Добавить">
         </div>
    </form>
</body>
</html>
