<?php

    if(isset($_GET['delId'])){

        include("dbconnection.php");
        $id = $_GET['delId'];
        $sql = "DELETE FROM users WHERE id=$id";
        if(mysqli_query($conn, $sql) === false){
            echo "<script>
                        alert('ID Not found');//Something went wrong
                        window.location.href = 'index.php';
                    </script>";
        }else{
            echo "<script>
                        alert('Record deleted Successfully');//Something went wrong
                        window.location.href = 'index.php';
                    </script>";
        }

    }else{
        header("Location: index.php");
    }

?>