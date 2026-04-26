```php
<?php
include 'db.php'; // database connection

// Fetch records
$sql = "SELECT * FROM students";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }
        table, th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        a {
            text-decoration: none;
            padding: 5px 10px;
        }
        .add {
            display: block;
            width: 150px;
            margin: 20px auto;
            text-align: center;
            background: green;
            color: white;
        }
        .edit { color: blue; }
        .delete { color: red; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Student Management System</h2>

<a href="add.php" class="add">Add New Student</a>

<table>
    <tr>
        <th>Sr No</th>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
        <th>Actions</th>
    </tr>

    <?php 
    $serial = 1; // 👈 serial counter
    while($row = $result->fetch_assoc()) { 
    ?>
    <tr>
        <td><?php echo $serial++; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['course']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $row['id']; ?>" class="edit">Edit</a>
            <a href="delete.php?id=<?php echo $row['id']; ?>" class="delete" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
```
