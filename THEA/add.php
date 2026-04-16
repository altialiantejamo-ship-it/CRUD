<?php> include "db1.php";?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Add Students</h2>
    <a href="view.php">View Student List</a>

    <form method= "POST">
        Name =<input type= "text" name= "name"><br><br>
        Course =<input type= "text" name= "course"><br><br>
        <button type="submit" nmae= "save">Save</button>
    </form>

<?php
if (isset($_POST['save'])){
    $name =$_POST['name'];
    $conn =$_COURSE['corse'];

    $sql ="INSERT INTO students(name,course)
    VALUES ('$name',$'course')";

    mysql_query($conn, $SQL);

    header("Location: add.php");

}
?>
</body>
</html>