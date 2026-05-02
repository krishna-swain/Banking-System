<?php include 'connect.php'; ?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">Transaction History</div>

<table>
<tr>
<th>ID</th><th>Account Number</th><th>Type</th><th>Amount</th><th>Date</th>
</tr>

<?php
$res=mysqli_query($conn,"SELECT t.*, a.account_no FROM transactions t JOIN accounts a ON t.account_id = a.id");

while($row=mysqli_fetch_assoc($res)){
?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['account_no'] ?></td>
<td><?= $row['type'] ?></td>
<td><?= $row['amount'] ?></td>
<td><?= $row['created_at'] ?></td>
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