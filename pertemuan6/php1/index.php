<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>soal no 1</h1>
    <br>
    <?php
    // soal no 1
    for ($i = 0; $i <= 10; $i++) {
        if($i % 2 == 0 ){
            echo " " . $i;
        }
    }
    // soal no 2 

    ?>
    <br>
    <h1>soal no 2</h1>
    <table border="1" cellpadding="10" cellspacing="0">
        <?php
        echo "<td style='background-color: white;'><b>bilangan</b></td>";
        for ($a = 1; $a <= 10; $a++) {
            echo "<td>" . $a . "</td>";
        }
        for ($i = 1; $i <= 10; $i++) {
            echo "<tr>";
            echo "<td>" . $i . "</td>";
            for ($j = 1; $j <= 10; $j++) {
                $hasil = $i * $j;
                if (($i % 2 == 1) && ($j % 2 == 1)) {
                    echo "<td style='background-color: yellow'>" . $hasil . "</td>";
                } else {
                    echo "<td style='background-color: cyan'>" . $hasil . "</td>";
                }
            }
            echo "</tr>";
        }
        ?>
    </table>
</body>

</html>