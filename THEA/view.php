<?php include "db1.php";?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Student List</h2>
    <a href ="add.php">Add Students</a><br><br>

    <table border= "1" cellpadding="10"></table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Course</th>
        <th>Action</th>
    </tr>

<?php
$sql = "SELECT * FROM students";
$result =mysql_query($conn, $sql);

while ($rows =mysql_fetch($conn, $sql)){

?> 
   
    <tr>
       <td><?php echo $rows['id'];?></td>
       <td><?php echo $rows['name'];?></td>
       <td><?php echo $rows['course'];?></td>
       <td>
    <tr>
<?php}?>
    </table>        
</body>
</html>