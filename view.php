<?php
include 'dbconnection.php';

if (isset($_GET['viewId'])) {

    $id = intval($_GET['viewId']); 
    $sql = "SELECT * FROM users WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>View User</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    background: #f4f6f9;
                    margin: 0;
                    padding: 0;
                }
                .container {
                    max-width: 600px;
                    margin: 50px auto;
                    background: #fff;
                    padding: 30px;
                    border-radius: 10px;
                    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                }
                h2 {
                    text-align: center;
                    margin-bottom: 20px;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                }
                th, td {
                    padding: 12px 15px;
                    border: 1px solid #ddd;
                    text-align: left;
                }
                th {
                    background: #007bff;
                    color: #fff;
                }
                tr:nth-child(even) { background: #f9f9f9; }
                tr:hover { background: #eef6ff; }
                a.back {
                    display: block;
                    text-align: center;
                    margin-top: 15px;
                    color: #007bff;
                    text-decoration: none;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <h2>View User Details</h2>
                <table>
                    <tr>
                        <th>ID</th>
                        <td><?php echo $user['id']; ?></td>
                    </tr>
                    <tr>
                        <th>First Name</th>
                        <td><?php echo $user['fname']; ?></td>
                    </tr>
                    <tr>
                        <th>Last Name</th>
                        <td><?php echo $user['lname']; ?></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td><?php echo $user['email']; ?></td>
                    </tr>
                </table>
                <a href="index.php" class="back">⬅ Back to Home</a>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "<script>alert('No record found'); window.location.href='index.php';</script>";
    }

} else {
    ?>
    <script>
        let id = prompt('Enter User ID to view:');
        let num = parseInt(id);
        if (!isNaN(num)) {
            window.location.href = 'view.php?viewId=' + num;
        } else {
            alert('Please enter a valid ID');
            window.location.href = 'index.php';
        }
    </script>
    <?php
}
?>
