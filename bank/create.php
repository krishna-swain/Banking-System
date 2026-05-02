<!DOCTYPE html>
<html>
<head>
     <link rel="stylesheet" href="style.css">
</head>
<body>
    

<div class="navbar"><b>Create Account</b></div>

<div class="create">
<div class="card">

    <form action="insert.php" method="POST">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="number" name="balance" placeholder="Balance" required>
    <button class="create-btn" name="submit">Create Account</button>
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