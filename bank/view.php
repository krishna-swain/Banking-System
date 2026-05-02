<?php include 'connect.php'; ?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar"><b>ACCOUNTS</b></div>

<table>
<tr>
<th>Sl No.</th><th>Account No</th><th>Name</th><th>Email</th><th>Balance</th><th>Action</th>
</tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM accounts");
$i=1;
while($row=mysqli_fetch_assoc($res)){
?>
<tr>
<td><?= $i++ ?></td>
<td><?= $row['account_no'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['email'] ?></td>
<td><?= $row['balance'] ?></td>

<td>
    <a class="edit-btn" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
    
    <a class="delete-btn" 
       href="delete.php?id=<?= $row['id'] ?>"
       onclick="return confirm('Are you sure you want to delete?')">
       Delete
    </a>
</td>

</tr>
<?php } ?>
</table>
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