<?php
include 'connect.php';

$id=$_GET['id'];
$data=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM accounts WHERE id=$id"));

if(isset($_POST['submit'])){
mysqli_query($conn,"UPDATE accounts SET
name='{$_POST['name']}',
email='{$_POST['email']}',
balance='{$_POST['balance']}'
WHERE id=$id");

header("Location:view.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">Update Your Account</div>
<div class="edit">
<div class="card">
    <form method="POST">
    <input type="text" name="name" value="<?= $data['name'] ?>">
    <input type="email" name="email" value="<?= $data['email'] ?>">
    <input type="number" name="balance" value="<?= $data['balance'] ?>">
    <br><br>
    <button class="edits-btn" name="submit">Update</button>
    </form>
</div>
</div>
<button  class="back-btn" onclick="goBack()">⬅ Back</button>
<script>
function goBack() {
    window.history.back();
}


window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
        window.location.reload();
    }
});
</script>
</body>
</html>