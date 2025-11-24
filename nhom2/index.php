<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP - Bài 1</title>
</head>
<body>
    <?php
    //1 .cú pháp in ra màn hình
    echo "hello world <br>";

    echo "PHP <br>";

    //2. Biến
    // Cú pháp: $ + tên biến = giá trị của biến
    $ten = "Pham Son";
    $tuoi = 22; 
    echo "Xin chào " .$ten . " " . $tuoi . " tuổi";
    echo "<br>";
    echo $tuoi . "<br>";
    //3. Hằng là giá trị cố định và không thể thay đổi
    define("soPI", 3.14);
    echo soPI . "<br>";
    //4. phân biệt '  ' và "  "
    echo '$ten' . "<br>"; //Biến bên trong dấu nháy đơn được coi là chuỗi ký tự thông thường, biến bên trong được coi là là một chuỗi ký tự cố định
    echo "$ten" . "<br>"; //Php sẽ là một biến và thay thế nó bằng giá trị của biến đó.
    //5. chuỗi
    //5.1 kiểm tra độ dài của chuỗi
    echo strlen($ten) . "<br>";
    //5.2 đếm số từ
    echo str_word_count($ten) . "<br>";
    //5.3 tìm kiếm kí tự trong chuỗi
    echo strpos($ten, "S") . "<br>";
    //5.4 thay the kí tự
    echo str_replace("S", "s", $ten) . "<br>";
    //6. Toán tử
    $soThuNhat = 10;
    $soThuHai = 5;
    //+ - * / %
    // += -= *= /= %=
    // so sánh == != > < >= <= ===
    echo $soThuNhat + $soThuHai . "<br>";

    //7. Câu điều kiện
    // if("Điều kiện"){
    // logic
    //}
    //else {
    //logic
    //}
        $tongHaiSo = $soThuHai + $soThuNhat;
if ($tongHaiSo == 15) {
    echo "$tongHaiSo BẰNG 15.";
} 
elseif ($tongHaiSo > 15) {
    echo "$tongHaiSo LỚN HƠN 15.";
} else {

    echo "($tongHaiSo) NHỎ HƠN 15.";
}
    //8. switch case
    $color ="red";
    switch ($color){
        case "red":
            echo "is red";
            break;
        case "blue":
            echo "is blue";
            break;
        default:  
            echo "no color";
            break;
        }
    //9, vòng lặp for
    for ($i=0; $i < 100; $i++){
        echo $i . "<br>";
    }
    ?>
</body>
</html>