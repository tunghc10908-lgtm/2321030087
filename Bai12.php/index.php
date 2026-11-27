<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        //Code php viết ở đây
        echo "Hello World! <br>";

        //Biến $
        $hoten = "Hoàng Duy Tùng";
        $tuoi = 21;

        // Nối chuỗi .
        echo $hoten . " " . $tuoi . " tuổi" . "<br>";

        $soThuNhat = 10;
        $soThuHai = 5;

        //+ - * / %
        $ketQua = $soThuNhat + $soThuHai;
        echo $ketQua . "<br>";

        //+= -= /= *= %=
        $soThuNhat+=$soThuHai;
        echo $soThuNhat . "<br>";

        $diem = 5;
        if($diem < 4){
            echo "Truot mon!";
        }
        elseif($diem >= 4 && $diem <5){
            echo "D";
        }
        elseif($diem >= 5 && $diem <7){
            echo "C";
        }
        elseif($diem >= 7 && $diem <8){
            echo "B";
        }
        else{
            echo "A";
        }

    echo "<br>";

    //8. switch case
    $color = "blue";
    switch($color){
        case "red":
            echo "<br>";
            echo "IS RED";
            break;
        case "blue":
            echo "<br>";
            echo "IS BLUE";
            break;
        default;
            echo "<br>";
            echo "no color";
            break;
    }

    for ($i =0; $i < 100 ; $i++){
        echo $i . "<br>";
    }

    ?>
</body>
</html>