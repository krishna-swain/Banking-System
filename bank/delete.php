<?php
include 'connect.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM accounts WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $result = mysqli_stmt_execute($stmt);

    if ($result) {
        header("Location: view.php");
        exit;
    } else {
        echo "Delete Failed: " . mysqli_error($conn);
    }
} else {
    echo "Invalid Request";
}
?>