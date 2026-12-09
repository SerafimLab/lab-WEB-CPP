<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <p>Завдання 1: 
        <?php
            $name = 'Bob';

            if (strlen($name) < 4) {
                print 'That is a short name';
            }
        ?>
    </p>
    <!-- 2 -->
    <p>Завдання 2: 
        <?php
            $laundryWeightKg = 7;

            if ($laundryWeightKg < 9) {
                print 'Fits in standard machine';
            } else {
                print 'Needs medium to large machine';
            }
        ?>
    </p>
    <!-- 3 -->
    <p>Завдання 3: 
        <?php
            $vehicle = 'bus';

            switch ($vehicle) {
                case 'bus':
                    print 'Beep beep';
                    break;
                case 'train':
                    print 'Runs on tracks';
                    break;
                case 'car':
                    print 'Has at least three wheels';
                    break;
                case 'helicopter':
                    print 'Can fly';
                    break;
                case 'bicycle':
                    print "You never forget once you've learned";
                    break;
                default:
                    print "You've chosen the road less traveled";
            }
        ?>
    </p>
    <!-- 4-->
    <p>Завдання 4: 
       <?php
            $userNameCorrect = true;
            $passwordCorrect = true;

            if ($userNameCorrect && $passwordCorrect) {
                print 'You are now logged in';
            } else {
                print 'Invalid credentials, please try again';
            }
        ?>
    </p>
</body>
</html>