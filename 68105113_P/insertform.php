<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <title>บันทึกข้อมูลพนักงาน</title>
</head>
<body>
    <div class="container my-3">
        <h2>เเบบฟอร์มบันทึกข้อมูลพนักงาน</h2>
    <form action="insertdata.php" method="POST">
        <div class="form-grom mb-3">
         <label for="">ชื่อ</label>
        <input type="text" name="fname" id="" class="form-control">
         </div>
         <div class="form-grom mb-3">
         <label for="">นามสกุล</label>
        <input type="text" name="lname" id="" class="form-control">
        </div>
         <div class="form-grom mb-3">
         <label for="gender">เพศ</label>
        <input type="radio" name="gender" value="male">ชาย
         <input type="radio" name="gender" value="female">หญิง
       <input type="radio" name="gender" value="male">อื่นๆ
        </div>
        <div class="form-grom mb-3">
         <label for="ทักษะเพศ"> </label>
        <input type="checkbox" name="skills[]" value="JAVA">JAVA
         <input type="checkbox" name="skills[]" value="PHP">PHP
       <input type="checkbox" name="skills[]" value="Python">Python
    <input type="checkbox" name="skills[]" value="html">html
        </div>
        <input type="submit" value="บันทึกข้อมูล" class="btn btn-success">
         <input type="reset" value="ล้างข้อมูล" class="btn btn-danger">
        <a href="index.php" class="btn btn-info">กลับไปหน้าแรก</a> 
    </form>
    </div>
</body>
</html>