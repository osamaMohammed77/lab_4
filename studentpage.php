<?php
// require_once "db.php"; 
include "db.php";

// $createTableSql = "CREATE TABLE IF NOT EXISTS student (
//     std_id INT AUTO_INCREMENT PRIMARY KEY,
//     std_name VARCHAR(100) NOT NULL,
//     statuss TINYINT(1) NOT NULL DEFAULT 1
// )";

// $pdo->query($create  TableSql);
// echo "تم إنشاء جدول student بنجاح";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $std_name = $_POST["std_name"];
    $statuss = $_POST["statuss"];

    if ($std_name != "") {
        $insertSql = "INSERT INTO student (std_name, statuss) VALUES ('$std_name', $statuss)";
       if ($conn->query($insertSql)) { 
            header("Location: studentpage.php"); // عشان عند التحديث للصفحة لا يتم اضافة اطالب مره اخرى
            exit;
       }
    }
}

//BDO
$sql = "SELECT std_id, std_name, statuss FROM student ORDER BY std_id ASC";
// $stmt = $pdo->query($sql);
// $students = $stmt->fetchAll(PDO::FETCH_ASSOC); // هنا نحول البيانات التي تجلب من قاعده البيانات الى مصفوفه باستخدام ال php

// oop طريقة
$result = $conn->query($sql);
$students = $result->fetch_all(MYSQLI_ASSOC);

$count = count($students);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>قائمة الطلاب</title>
    <style>
        body {
            background-color: #f5f7fa;
            margin: 40px;
        }
        table {
            width: 65%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #2c3e50;
            color: #fff;
        }
        .pass {
            color: #137333;
            font-weight: bold;
        }
        .fail {
            color: #c5221f;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <table>
        <thead>
            <tr>
                <th>رقم الطالب (std_id)</th>
                <th>اسم الطالب (std_name)</th>
                <th>الحالة (status)</th>
            </tr>
        </thead>
        <tbody>
<div class="add-box">
        <form method="POST" action=""> 
            <input type="text" name="std_name" placeholder="اسم الطالب" required>
            <select name="statuss">
                <option value="1">ناجح</option>
                <option value="0">راسب</option>
            </select>
            <button type="submit">إضافة</button>
        </form>
    </div>

 

<?php 
if ($count > 0) { for ($i = 0; $i < $count; $i++)
 { ?>
                <?php
                $id = $students[$i]["std_id"];
                $name = $students[$i]["std_name"];

                if ($students[$i]["statuss"] == 1) {
                    $statusText = '<span class="pass">ناجح</span>';
                } else {
                    $statusText = '<span class="fail">راسب</span>';
                }
                ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><?php echo $name; ?></td>
                    <td><?php echo $statusText; ?></td>
                </tr>
            <?php }
            } else { ?>
                <tr>
                    <td colspan="3">لا توجد سجلات في الجدول حالياً </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>