<!-- <!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">Transaction</div>

<form action="process.php" method="POST">
<input type="text" name="account_no" placeholder="Account Number" required>
<input type="number" name="amount" placeholder="Amount" required>

<button name="deposit">Deposit</button>
<button name="withdraw">Withdraw</button>
</form>

</body>
</html> -->
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">Transaction</div>

<div class="transaction">
<div class="card">

<h1 style="text-align:center; "><b>Deposit / Withdraw</b></h1>
<br>
<form action="process.php" method="POST">

    <input type="text" name="account_no" placeholder="Enter Account Number" required>

    <input type="number" name="amount" placeholder="Enter Amount" required>
<br><br>
    <div class="btn-group">
        <button class="deposit-btn" name="deposit">Deposit</button>
        <button class="withdraw-btn" name="withdraw">Withdraw</button>
    </div>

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