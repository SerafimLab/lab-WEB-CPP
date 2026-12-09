<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p>
        <?php
            $scoreFloat = 55.9;
            $scoreInt = (int)$scoreFloat;

            print gettype($scoreFloat) . " scoreFloat = " . $scoreFloat . "<br>";
            echo gettype($scoreInt) . " scoreInt = " . $scoreInt . "\n";
        ?>
    </p>
    <p>
        <?php
            $age = 21;
            print var_dump($age) . "<br>"; 
            $age = NULL;
            print var_dump($age)."<br>"; 
            unset($age);
            print var_dump($age); 
        ?>
    </p>
</body>
</html>
