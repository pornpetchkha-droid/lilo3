<?php
//1.เชื่อมต่อฐานข้อมูล
require('dbconnect.php');

//2.รับค่าที่ส่งมาจากฟอร์มลงในตัวเเปร
$fname=$_POST["fname"];
$lname=$_POST["lname"];
$gender=$_POST["gender"];
$emskill=implode(",",$_POST["skills"]); //แปลง array ให้เป็น string

//3.บันทึกข้อมูล
$sql = "INSERT INTO employees(fname,lname,gender,skills) VALUES('$fname','$lname','$gender','$emskill')";

$result=mysqli_query($connect,$sql);//สั่งรันคำสั่ง sql
if($result){
    header("location:index.php");
}else{
    echo mysqli_errors($connect);
}

?>

