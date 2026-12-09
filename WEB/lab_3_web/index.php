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
            $name = 'Макс';
            print $name . ' вивчає PHP' . "<br>";
            $fruit = "apple";
            print $fruit . 'juice is made from apples'."<br>";
            $fruit = 'orange';
            print $fruit . "juice is made from oranges.";
        ?> 
    </p>
    <p>
        <?php
            $happyMessage = 'PHP is fun' . '<br>' . ':-)'. '<br>'.':-)' ;
            print $happyMessage . "<br>";
        ?>
    </p>
</body>
</html>