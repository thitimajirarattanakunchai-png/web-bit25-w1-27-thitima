<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>While Loop</title>

<style>
body{
    font-family: Arial, sans-serif;
    background: linear-gradient(to right, #74ebd5, #9face6);
    margin: 0;
}

/* กรอบหลัก */
.container{
    width: 70%;
    max-width: 800px;
    margin: 35px auto;
    background: skyblue;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 0 16px rgba(16, 82, 42, 0.2);
}

/* หัวข้อ */
h1{
    text-align: center;
    color: #f58ae3;
    font-size: 38px;
    margin-bottom: 25px;
}

/* ปุ่ม For Loop */
.for-link{
    text-align: center;
    margin: 30px 0;
}

.for-link a{
    display: inline-block;
    padding: 12px 40px;
    background: #6c63ff;
    color: white;
    font-size: 26px;
    font-weight: bold;
    text-decoration: none;
    border-radius: 50px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    transition: 0.3s;
}

.for-link a:hover{
    background: #4f46e5;
    transform: translateY(-3px);
}

/* ฟอร์ม */
.form-box{
    text-align: center;
}

label{
    font-size: 26px;
    font-weight: bold;
}

input[type="number"]{
    width: 280px;
    padding: 12px;
    font-size: 16px;
    border: 3px solid #6c63ff;
    border-radius: 18px;
}

input[type="submit"]{
    padding: 12px 25px;
    font-size: 20px;
    background: #6c63ff;
    color: white;
    border: none;
    border-radius: 18px;
    cursor: pointer;
    margin-left: 10px;
}

input[type="submit"]:hover{
    background: #4f46e5;
}

/* ผลลัพธ์ */
.result{
    margin-top: 25px;
    font-size: 20px;
    line-height: 2;
    text-align: center;
    font-weight: bold;
}

.result h2{
    margin-bottom: 20px;
}
</style>
</head>

<body>

<div class="container">

    <h1>งานที่ 1 ธิติมา จิรารัตนกุลชัย เลขที่ 27</h1>

    <div class="for-link">
        <a href="index.php">For Loop</a>
    </div>

    <div class="form-box">
        <form action="" method="GET">

            <label>เลขแม่สูตรคูณ</label>
            <br><br>

            <input type="number" name="num" required>

            <input type="submit" value="คำนวณ">

        </form>
    </div>

    <div class="result">
    <?php
    if (isset($_GET["num"])) {
        $num = $_GET["num"];

        echo "<h2>สูตรคูณแม่ " . $num . "</h2>";

        $i = 1;

        while ($i <= 12) {
            echo $num . " x " . $i . " = " . ($num * $i) . "<br>";
            $i++;
        }
    }
    ?>
    </div>

</div>

</body>
</html>