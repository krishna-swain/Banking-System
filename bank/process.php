<?php
include 'connect.php';

$account_no = $_POST['account_no'];
$amount = $_POST['amount'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM accounts WHERE account_no='$account_no'")
);

$id = $data['id'];
$current = $data['balance'];

if(isset($_POST['deposit'])){
    mysqli_query($conn,"UPDATE accounts SET balance=balance+$amount WHERE id=$id");

    mysqli_query($conn,"INSERT INTO transactions(account_id,type,amount)
    VALUES($id,'Deposit',$amount)");
}

if(isset($_POST['withdraw'])){
    if($amount > $current){
        echo "Insufficient Balance";
        exit;
    }

    mysqli_query($conn,"UPDATE accounts SET balance=balance-$amount WHERE id=$id");

    mysqli_query($conn,"INSERT INTO transactions(account_id,type,amount)
    VALUES($id,'Withdraw',$amount)");
}

header("Location:view.php");
?>