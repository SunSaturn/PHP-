<?php
	$file = file_get_contents("file.txt");
	$file_array = explode(';', $file);

    file_put_contents("file.txt", $file_array[0].";");

        for ($j = 1; $j<count($file_array); $j++)
        {
            $line = explode(',', $file_array[$j]);
            $a1 = $line[4];
            $a2 = $line[5];
            $a3 = $line[6];
            $a4 = $line[7];
            $a5 = $line[8];
            $a6 = $line[9];
            $b1=abs((float)$a1);
            $b2=abs((float)$a2);
            $b3=abs((float)$a3);
            $b4=abs((float)$a4);
            $b5=abs((float)$a5);
            $b6=abs((float)$a6);

	        if ( (($b1!=2) and ($b2!=2) and ($b3!=2) and ($b4!=2) and ($b5!=2) and ($b6!=2)) )
                                  {
                                        file_put_contents("file.txt", $file_array[$j] . ";", FILE_APPEND);
                                  }
            } 
            
	  header("Location: done.html");
	  
      $fh = fopen("file.txt", 'r+') or die("can't open file"); //удаление лишнего символа ;
      $stat = fstat($fh);
      ftruncate($fh, $stat['size']-1);
      fclose($fh); 
?>
