<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        //kiírás
	    echo '<p>Ezt a PHP írta.</p>';
        
        echo '<br>';
        
        //konstans
        define("GREETING", "Hello, Világ!");
        echo constant("GREETING");
        
        //változók
        $szoveg1 = 'szoveg1'; 
        $szoveg2 = "szoveg2";
        echo '<br>';
        echo "A két szöveg együtt: ".$szoveg1."+".$szoveg2;
        echo '<br>';
        echo "A szöveg egy idézőjelben: $szoveg1+$szoveg2";
        echo '<br>A szöveg egy apostróf idézőjelben: $szoveg1+$szoveg2';
        echo '<br>';
        
        var_dump($GLOBALS);
        echo '<br>';
       
        //összefűzés
        $szoveg8 = "Szép";
        $szoveg8 .=" napot!";  //- jelentése += Javaban
        echo $szoveg8;
        echo '<br>';
        
        // számok
        echo pow(2.0, 1024); //hatványozás
        $tort1 = 3.56;
        $tort2 = 2.04;
        echo"<br> A két szám összege: ".($tort1 + $tort2);

        //logikai
        $logikai1 = true;
        $logikai2 = false;
        echo "<br>A két logikai érték: $logikai1, $logikai2";
        echo '<br>';
        echo json_encode($logikai1);
        echo " ";
        echo json_encode($logikai2);
        echo '<br>';
        
        //tömb
        $a = array("red", "green", "blue");
        print_r($a);
        $a[] = "cheese";
        print_r($a);
        array_push($a, "blue" );
        echo '<br>';
        print_r($a);
        $a [0]= "blue";
        echo "<br>lista méret: ".count($a)."<br>";
        print_r($a);
        echo '<br>';
        
        //operatorok
        echo (8/3)."<br>";
        echo (8.0/3)."<br>";
        echo floor(8/3)."<br>";
    ?>
    <p>Ezt a HTML írta.</p>
</body>
</html>