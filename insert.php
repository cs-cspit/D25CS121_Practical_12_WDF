<?php
include 'dbconnection.php';

$fname = $lname = $email = "";

if (isset($_GET['editId'])) {
    $id = $_GET['editId'];
    $sql = "SELECT * FROM users WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        $fname = $data['fname'];
        $lname = $data['lname'];
        $email = $data['email'];
    }
}

if (isset($_POST['fname'], $_POST['lname'], $_POST['email'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];

    if (isset($_GET['editId'])) {
        $id = $_GET['editId'];
        $sql = "UPDATE users SET fname='$fname', lname='$lname', email='$email' WHERE id='$id'";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Record updated successfully'); window.location='index.php';</script>";
        }
    } else {
        $sql = "INSERT INTO users(fname, lname, email) VALUES('$fname', '$lname', '$email')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Record inserted successfully'); window.location='index.php';</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($_GET['editId']) ? 'Update Record' : 'Insert Record'; ?></title>
        <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 500px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #0056b3;
        }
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
        <h2><?php echo isset($_GET['editId']) ? 'Update User' : 'Insert User'; ?></h2>
        <form method="POST">
            <input type="text" name="fname" value="<?php echo $fname; ?>" placeholder="First Name" required>
            <input type="text" name="lname" value="<?php echo $lname; ?>" placeholder="Last Name" required>
            <input type="email" name="email" value="<?php echo $email; ?>" placeholder="Email" required>
            <button type="submit"><?php echo isset($_GET['editId']) ? 'Update' : 'Submit'; ?></button>
        </form>
        <a href="index.php" class="back">⬅ Back to Home</a>
    </div>
</body>
</html>
