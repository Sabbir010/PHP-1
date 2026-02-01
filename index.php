<?php

    echo '<a href="contact.php">Contact Us</a>'
    echo "<h1>Hello World</h1>
    
    
    ";

    echo '<br>';

    $number1 = 40;
    $name = "Sabbir";
    $number2 = 60;

    $result = $number1 + $number2;
    echo "The result is=".$result;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP-1</title>
</head>
<body>
    <h1>This Is Our First Class On PHP</h1>
    <?php
    echo 'hello World form html body';
    $marks = [74, 67, 98, 90];
    // echo $marks[2].'<br>';
    // echo $marks[0].'<br>';
    // echo $marks[1].'<br>';
    // echo $marks[3].'<br>';

    for($i=0; $i<=3; $i==){
      echo  $marks[$i].'<br>';
    }

    ?>
</body>
</html>