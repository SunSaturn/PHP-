<html>
<head>
<title>Форма 1. Основные данные.</title>
</head>
<body>
<center><h2>Основная информация об абитуриенте</h2></center>
      <div align="center">
        <form action="form2.php" method="POST">  
            ФИО<br>
            <input type="text" name="FIO" >
            <br>
            Дата рождения<br>
            <input type="date" name="birth">
            <br>
            Год окончания школы<br>
            <input type="text" name="school">
            <br>
            <label class="container">
               Необходимо общежитие
              <input type="checkbox" name="obshaga">
              <span class="checkmark"></span>
            </label>
          <div style="margin-top: 25px;">
              <input type="submit" name="" value="Подтвердить">
          </div>
        </form>
      </div>
 </body>
</html>
