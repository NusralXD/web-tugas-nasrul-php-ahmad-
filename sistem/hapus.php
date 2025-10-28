<?php
    include 'config.php';
    $id = $_GET['id'];
    $sql = "DELETE FROM user WHERE UserId='$id'";
    mysqli_query($connect, $sql);
    header("Location:sistem.tes.php");
    
?>
