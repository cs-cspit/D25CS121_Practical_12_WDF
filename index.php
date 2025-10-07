<?php
include 'dbconnection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User CRUD</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 900px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #007bff;
            color: #fff;
        }
        tr:nth-child(even) { background: #f9f9f9; }
        tr:hover { background: #eef6ff; }
        a {
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 5px;
            margin-right: 5px;
        }
        a.edit { background: #28a745; color: #fff; }
        a.delete { background: #dc3545; color: #fff; }
        a.view { background: #17a2b8; color: #fff; }
        a.add { background: #007bff; color: #fff; margin-bottom: 15px; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <h2>User CRUD Application</h2>
        <a href="insert.php" class="add">➕ Add New User</a>
        <table>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Control</th>
            </tr>
            <?php
            $sql = "SELECT * FROM users";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $id = $row['id'];
                    echo "<tr>
                            <td>{$id}</td>
                            <td>{$row['fname']}</td>
                            <td>{$row['lname']}</td>
                            <td>{$row['email']}</td>
                            <td>
                                <a href='insert.php?editId={$id}' class='edit'>Edit</a>
                                <a href='delete.php?delId={$id}' class='delete' onclick='return confirm(\"Are you sure?\");'>Delete</a>
                                <a href='view.php?viewId={$id}' class='view'>View</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center;'>No Record Found</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>
