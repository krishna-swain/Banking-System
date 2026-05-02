<?php include 'connect.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
Welcome <?= $_SESSION['user'] ?> 

</div>

<div class="container">
<div class="card">

<a href="create.php"><button>Create Account</button></a>
<a href="view.php"><button>View Accounts</button></a>
<a href="transaction.php"><button>Transaction</button></a>
<a href="history.php"><button>History</button></a>
<a class="logout-btn" href="logout.php">⬅ Logout</a>

</div>
</div>

</body>
</html>