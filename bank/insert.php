<?php
include 'connect.php';

if(isset($_POST['submit'])){

    // Get last ID
    $result = mysqli_query($conn, "SELECT MAX(id) as max_id FROM accounts");
    $row = mysqli_fetch_assoc($result);

    $next_id = $row['max_id'] + 1;

    // Create account number
    $account_no = "AC" . (1000 + $next_id);

    // Insert
    $stmt = mysqli_prepare($conn,
    "INSERT INTO accounts (account_no, name, email, balance)
     VALUES (?, ?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "sssd",
        $account_no,
        $_POST['name'],
        $_POST['email'],
        $_POST['balance']
    );

    mysqli_stmt_execute($stmt);

    header("Location: view.php");
}
?>